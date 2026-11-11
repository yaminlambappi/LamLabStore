<?php

use App\Jobs\ProcessGumroadWebhook;
use App\Mail\AdminOrderNotificationMail;
use App\Mail\PurchaseConfirmationMail;
use App\Models\Bundle;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Product;
use App\Models\WebhookEvent;
use App\Services\Commerce\EntitlementService;
use App\Services\Gumroad\GumroadApiException;
use App\Services\Gumroad\GumroadSaleProcessor;
use App\Services\Gumroad\PingSignature;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    config([
        'services.gumroad.webhook_token' => 'test-webhook-token',
        'services.gumroad.signing_secret' => null,
        'services.gumroad.access_token' => null,
        'services.gumroad.seller_id' => 'seller123',
    ]);
    Mail::fake();

    $this->product = Product::factory()->published()->create(['gumroad_product_id' => 'gr_product_1==', 'gumroad_url' => 'https://lamlab.gumroad.com/l/solo-ops']);
});

function postPing(array $payload, array $headers = [], string $token = 'test-webhook-token')
{
    return test()->call('POST', "/webhooks/gumroad/{$token}", $payload, [], [], array_merge(
        ['CONTENT_TYPE' => 'application/x-www-form-urlencoded'],
        collect($headers)->mapWithKeys(fn ($v, $k) => ['HTTP_' . strtoupper(str_replace('-', '_', $k)) => $v])->all()
    ), http_build_query($payload));
}

it('rejects requests with a wrong or unconfigured token', function () {
    postPing(gumroadPayload(), token: 'wrong')->assertNotFound();

    config(['services.gumroad.webhook_token' => null]);
    postPing(gumroadPayload())->assertNotFound();

    expect(WebhookEvent::count())->toBe(0);
});

it('records a verified purchase as a paid order with customer and mapped item', function () {
    $payload = gumroadPayload(['sale_id' => 'sale_abc']);

    postPing($payload)->assertOk();

    $order = Order::with('items', 'customer')->sole();
    expect($order->gumroad_sale_id)->toBe('sale_abc')
        ->and($order->status)->toBe(Order::STATUS_PAID)
        ->and($order->amount_cents)->toBe(4900)
        ->and($order->gumroad_fee_cents)->toBe(490)
        ->and($order->verification)->toBe('token')
        ->and($order->needs_attention)->toBeFalse()
        ->and($order->customer->email)->toBe('buyer@example.com')
        ->and($order->customer->name)->toBe('Ada Buyer')
        ->and($order->items->sole()->product_id)->toBe($this->product->id)
        ->and($order->confirmation_sent_at)->not->toBeNull();

    expect(WebhookEvent::sole())->status->toBe(WebhookEvent::STATUS_PROCESSED)->order_id->toBe($order->id);

    Mail::assertSent(PurchaseConfirmationMail::class, fn ($mail) => $mail->hasTo('buyer@example.com'));
    Mail::assertQueued(AdminOrderNotificationMail::class);
});

it('is idempotent for duplicate deliveries', function () {
    $payload = gumroadPayload(['sale_id' => 'sale_dup']);

    postPing($payload)->assertOk();
    postPing($payload)->assertOk()->assertSee('duplicate');
    postPing($payload)->assertOk();

    expect(Order::count())->toBe(1)
        ->and(Customer::count())->toBe(1)
        ->and(WebhookEvent::sole()->duplicate_count)->toBe(2);

    Mail::assertSentCount(1);
});

it('accepts correctly signed pings and records the signature status', function () {
    config(['services.gumroad.signing_secret' => 'shhh']);
    $payload = gumroadPayload(['sale_id' => 'sale_signed']);

    postPing($payload, ['X-Gumroad-Signature' => PingSignature::sign(http_build_query($payload), 'shhh')])->assertOk();

    expect(WebhookEvent::sole()->signature_status)->toBe('valid')
        ->and(Order::sole()->verification)->toBe('signature');
});

it('rejects pings with an invalid or stale signature without creating orders', function () {
    config(['services.gumroad.signing_secret' => 'shhh']);
    $payload = gumroadPayload(['sale_id' => 'sale_forged']);

    postPing($payload, ['X-Gumroad-Signature' => PingSignature::sign(http_build_query($payload), 'wrong-secret')])->assertOk();
    postPing(gumroadPayload(['sale_id' => 'sale_stale']), ['X-Gumroad-Signature' => PingSignature::sign(http_build_query($payload), 'shhh', time() - 3600)])->assertOk();

    expect(Order::count())->toBe(0)
        ->and(WebhookEvent::pluck('status')->unique()->all())->toBe([WebhookEvent::STATUS_REJECTED])
        ->and(WebhookEvent::pluck('signature_status')->sort()->values()->all())->toBe(['invalid', 'stale']);
});

it('marks events for another seller as invalid', function () {
    postPing(gumroadPayload(['seller_id' => 'someone-else']))->assertOk();

    expect(Order::count())->toBe(0)
        ->and(WebhookEvent::sole()->status)->toBe(WebhookEvent::STATUS_INVALID);
});

it('marks malformed payloads as invalid', function () {
    postPing(['resource_name' => 'sale', 'email' => 'x@example.com'])->assertOk();
    postPing(gumroadPayload(['sale_id' => 'sale_bad', 'email' => 'not-an-email']))->assertOk();

    expect(Order::count())->toBe(0)
        ->and(WebhookEvent::pluck('status')->unique()->all())->toBe([WebhookEvent::STATUS_INVALID]);
});

it('synchronises refunds and revokes access', function () {
    $payload = gumroadPayload(['sale_id' => 'sale_refund']);
    postPing($payload)->assertOk();

    $order = Order::sole();
    expect(app(EntitlementService::class)->canAccess($order->customer, $this->product))->toBeTrue();

    postPing(array_merge($payload, ['resource_name' => 'refund', 'refunded' => 'true']))->assertOk();

    $order->refresh();
    expect($order->status)->toBe(Order::STATUS_REFUNDED)
        ->and($order->refunded_amount_cents)->toBe(4900)
        ->and($order->refunded_at)->not->toBeNull()
        ->and(WebhookEvent::count())->toBe(2)
        ->and(app(EntitlementService::class)->canAccess($order->customer->fresh(), $this->product))->toBeFalse();

    Mail::assertQueued(AdminOrderNotificationMail::class, fn ($mail) => $mail->event === 'status');
});

it('handles a refund arriving before the sale without downgrading it later', function () {
    $payload = gumroadPayload(['sale_id' => 'sale_out_of_order']);

    postPing(array_merge($payload, ['resource_name' => 'refund', 'refunded' => 'true']))->assertOk();
    expect(Order::sole()->status)->toBe(Order::STATUS_REFUNDED);

    postPing($payload)->assertOk();

    expect(Order::count())->toBe(1)
        ->and(Order::sole()->status)->toBe(Order::STATUS_REFUNDED);
    Mail::assertNotSent(PurchaseConfirmationMail::class);
});

it('tracks disputes and dispute wins', function () {
    $payload = gumroadPayload(['sale_id' => 'sale_dispute']);
    postPing($payload);

    postPing(array_merge($payload, ['resource_name' => 'dispute', 'disputed' => 'true']));
    expect(Order::sole()->status)->toBe(Order::STATUS_DISPUTED);

    postPing(array_merge($payload, ['resource_name' => 'dispute_won', 'dispute_won' => 'true']));
    expect(Order::sole()->status)->toBe(Order::STATUS_PAID);
});

it('records unmapped products for follow-up instead of dropping the sale', function () {
    postPing(gumroadPayload(['sale_id' => 'sale_unmapped', 'product_id' => 'unknown==', 'product_permalink' => 'unknown', 'product_name' => 'Mystery']))->assertOk();

    $order = Order::with('items')->sole();
    expect($order->needs_attention)->toBeTrue()
        ->and($order->items->sole()->product_id)->toBeNull()
        ->and($order->items->sole()->gumroad_product_id)->toBe('unknown==')
        ->and(WebhookEvent::sole()->status)->toBe(WebhookEvent::STATUS_PROCESSED)
        ->and(WebhookEvent::sole()->error)->toContain('no LamLab product is mapped');
});

it('matches products by permalink when the product ID is not mapped', function () {
    postPing(gumroadPayload(['sale_id' => 'sale_permalink', 'product_id' => 'other==', 'product_permalink' => 'solo-ops']))->assertOk();

    expect(Order::with('items')->sole()->items->sole()->product_id)->toBe($this->product->id);
});

it('maps bundle purchases and grants access to every bundled product', function () {
    $second = Product::factory()->published()->create();
    $bundle = Bundle::factory()->published()->create(['gumroad_product_id' => 'gr_bundle==']);
    $bundle->products()->attach([$this->product->id => ['sort_order' => 0], $second->id => ['sort_order' => 1]]);

    postPing(gumroadPayload(['sale_id' => 'sale_bundle', 'product_id' => 'gr_bundle==', 'product_permalink' => 'bundle']))->assertOk();

    $customer = Customer::sole();
    expect(Order::with('items')->sole()->items->sole()->bundle_id)->toBe($bundle->id)
        ->and(app(EntitlementService::class)->productIdsFor($customer))->toEqualCanonicalizing([$this->product->id, $second->id]);
});

it('records discount usage exactly once', function () {
    $discount = Discount::factory()->create(['code' => 'LAUNCH20']);
    $payload = gumroadPayload(['sale_id' => 'sale_discount', 'offer_code' => 'launch20', 'price' => '3920']);

    postPing($payload);
    postPing($payload);

    expect($discount->fresh()->used_count)->toBe(1)
        ->and($discount->usages()->count())->toBe(1)
        ->and(Order::sole()->discount_code)->toBe('LAUNCH20');
});

it('flags test purchases', function () {
    postPing(gumroadPayload(['sale_id' => 'sale_test', 'test' => 'true']))->assertOk();

    expect(Order::sole()->is_test)->toBeTrue();
});

it('ignores subscription lifecycle events', function () {
    postPing(['resource_name' => 'cancellation', 'subscription_id' => 'sub_1', 'cancelled' => 'true'])->assertOk();

    expect(WebhookEvent::sole()->status)->toBe(WebhookEvent::STATUS_IGNORED)
        ->and(Order::count())->toBe(0);
});

it('reads the sale back from the Gumroad API when an access token is configured', function () {
    config(['services.gumroad.access_token' => 'token123']);
    Http::fake([
        'api.gumroad.com/v2/sales/sale_api*' => Http::response(['success' => true, 'sale' => [
            'id' => 'sale_api', 'email' => 'api-buyer@example.com', 'seller_id' => 'seller123', 'product_id' => 'gr_product_1==',
            'product_permalink' => 'solo-ops', 'product_name' => 'Solo', 'price' => 4900, 'gumroad_fee' => 400, 'currency' => 'usd',
            'refunded' => false, 'partially_refunded' => false, 'disputed' => false, 'dispute_won' => false, 'chargedback' => false,
            'created_at' => now()->toIso8601String(), 'license_key' => 'AAAA-BBBB', 'quantity' => 1,
        ]]),
    ]);

    // The ping says something different; the API is the source of truth.
    postPing(gumroadPayload(['sale_id' => 'sale_api', 'email' => 'spoofed@example.com', 'price' => '1']))->assertOk();

    $order = Order::with('customer')->sole();
    expect($order->verification)->toBe('api')
        ->and($order->customer->email)->toBe('api-buyer@example.com')
        ->and($order->amount_cents)->toBe(4900)
        ->and($order->license_key)->toBe('AAAA-BBBB');

    Http::assertSent(fn ($request) => str_contains($request->url(), 'access_token=token123'));
});

it('rejects pings for sales the Gumroad API does not know about', function () {
    config(['services.gumroad.access_token' => 'token123']);
    Http::fake(['api.gumroad.com/*' => Http::response(['success' => false, 'message' => 'The sale was not found.'], 404)]);

    postPing(gumroadPayload(['sale_id' => 'sale_fake']))->assertOk();

    expect(Order::count())->toBe(0)
        ->and(WebhookEvent::sole()->status)->toBe(WebhookEvent::STATUS_INVALID);
});

it('keeps events pending and retries when the Gumroad API is unavailable', function () {
    config(['services.gumroad.access_token' => 'token123']);
    Http::fake(['api.gumroad.com/*' => Http::response('Bad gateway', 502)]);

    $event = WebhookEvent::create([
        'provider' => 'gumroad', 'resource_name' => 'sale', 'external_id' => 'sale_retry',
        'idempotency_key' => WebhookEvent::keyFor('gumroad', 'sale', 'sale_retry'),
        'payload' => gumroadPayload(['sale_id' => 'sale_retry']), 'signature_status' => 'absent', 'status' => 'pending',
    ]);

    expect(fn () => (new ProcessGumroadWebhook($event->id))->handle(app(GumroadSaleProcessor::class)))
        ->toThrow(GumroadApiException::class);

    expect($event->fresh())->status->toBe(WebhookEvent::STATUS_PENDING)->attempts->toBe(1)
        ->and(Order::count())->toBe(0);
});

it('reconciles missed sales from the Gumroad Sales API', function () {
    config(['services.gumroad.access_token' => 'token123']);
    Http::fake(['api.gumroad.com/v2/sales*' => Http::response(['success' => true, 'next_page_key' => null, 'sales' => [[
        'id' => 'sale_missed', 'email' => 'late@example.com', 'seller_id' => 'seller123', 'product_id' => 'gr_product_1==',
        'product_name' => 'Solo', 'price' => 4900, 'gumroad_fee' => 400, 'currency' => 'usd', 'refunded' => false,
        'created_at' => now()->subHour()->toIso8601String(), 'quantity' => 1,
    ]]])]);

    $this->artisan('gumroad:reconcile', ['--days' => 2])->assertSuccessful();
    $this->artisan('gumroad:reconcile', ['--days' => 2])->assertSuccessful();

    expect(Order::sole())->gumroad_sale_id->toBe('sale_missed')->verification->toBe('api');
});
