<?php

use App\Jobs\ProcessGumroadWebhook;
use App\Mail\CustomerLoginLinkMail;
use App\Mail\PurchaseConfirmationMail;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\WebhookEvent;
use App\Services\Analytics\SalesAnalytics;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->admin = superAdmin();
});

it('protects sales pages from unauthorised staff', function () {
    [$user, $role] = staffWithRole('user');
    $order = Order::factory()->create();

    foreach ([route('orders.index'), route('orders.show', $order), route('orders.export'), route('customers.index'), route('webhook-events.index'), route('gumroad.index')] as $url) {
        $this->actingAs($user)->withSession(['role' => $role])->get($url)->assertStatus(401);
    }
});

it('lists, filters and shows orders', function () {
    $paid = Order::factory()->create(['product_name' => 'Paid one']);
    Order::factory()->create(['status' => Order::STATUS_REFUNDED, 'refunded_amount_cents' => 4900]);
    Order::factory()->create(['is_test' => true]);

    $this->actingAs($this->admin)->get(route('orders.index'))->assertOk();
    $this->actingAs($this->admin)->getJson(route('orders.index'))->assertOk()->assertJsonPath('recordsTotal', 2);
    $this->actingAs($this->admin)->getJson(route('orders.index', ['status' => 'refunded']))->assertOk()->assertJsonPath('recordsTotal', 1);
    $this->actingAs($this->admin)->getJson(route('orders.index', ['test' => 'include']))->assertOk()->assertJsonPath('recordsTotal', 3);

    $this->actingAs($this->admin)->get(route('orders.show', $paid))->assertOk()->assertSee($paid->reference)->assertSee('Paid one');
});

it('exports orders as CSV without formula injection', function () {
    $customer = Customer::factory()->create(['name' => '=HYPERLINK("http://evil")']);
    Order::factory()->create(['customer_id' => $customer->id, 'product_name' => 'Template']);

    $response = $this->actingAs($this->admin)->get(route('orders.export'));
    $response->assertOk();
    $csv = $response->streamedContent();

    expect($csv)->toContain('Reference,"Purchased at"')
        ->and($csv)->toContain('Template')
        ->and($csv)->toContain("'=HYPERLINK");
});

it('revokes and restores access for an order', function () {
    $product = Product::factory()->create();
    $customer = customerOwning($product);
    $order = $customer->orders()->first();

    $this->actingAs($this->admin)->post(route('orders.toggle-access', $order))->assertRedirect();
    expect($order->fresh()->access_revoked_at)->not->toBeNull()
        ->and(app(\App\Services\Commerce\EntitlementService::class)->canAccess($customer, $product))->toBeFalse();

    $this->actingAs($this->admin)->post(route('orders.toggle-access', $order))->assertRedirect();
    expect($order->fresh()->access_revoked_at)->toBeNull();
});

it('resends purchase confirmations', function () {
    Mail::fake();
    $order = customerOwning(Product::factory()->create())->orders()->first();

    $this->actingAs($this->admin)->post(route('orders.resend-confirmation', $order))->assertRedirect();

    Mail::assertSent(PurchaseConfirmationMail::class, fn ($mail) => $mail->hasTo($order->customer->email));
});

it('links unmapped order items to a product', function () {
    $product = Product::factory()->create();
    $order = Order::factory()->create(['needs_attention' => true]);
    $item = $order->items()->create(['name' => 'Unknown', 'gumroad_product_id' => 'x==', 'unit_price_cents' => 4900]);

    $this->actingAs($this->admin)->put(route('orders.link-item', [$order, $item]), ['target' => "product:{$product->id}"])->assertRedirect();

    expect($item->fresh()->product_id)->toBe($product->id)
        ->and($order->fresh()->needs_attention)->toBeFalse();

    $other = Order::factory()->create();
    $this->actingAs($this->admin)->put(route('orders.link-item', [$other, $item]), ['target' => "product:{$product->id}"])->assertNotFound();
});

it('shows customers with purchase history and manages notes and status', function () {
    Mail::fake();
    $product = Product::factory()->create();
    $customer = customerOwning($product);

    $this->actingAs($this->admin)->getJson(route('customers.index'))->assertOk()->assertJsonPath('recordsTotal', 1);
    $this->actingAs($this->admin)->get(route('customers.show', $customer))->assertOk()->assertSee($customer->email)->assertSee($product->name);

    $this->actingAs($this->admin)->post(route('customer-notes.store', $customer), ['body' => 'Asked about licensing.'])->assertRedirect();
    expect($customer->notes()->sole()->user_id)->toBe($this->admin->id);

    $this->actingAs($this->admin)->post(route('customers.login-link', $customer))->assertRedirect();
    Mail::assertSent(CustomerLoginLinkMail::class);

    $this->actingAs($this->admin)->put(route('customers.update', $customer), ['status' => 'blocked'])->assertRedirect();
    expect($customer->fresh()->isBlocked())->toBeTrue();
});

it('shows and retries webhook events', function () {
    Queue::fake();
    $event = WebhookEvent::create([
        'provider' => 'gumroad', 'resource_name' => 'sale', 'external_id' => 'sale_1',
        'idempotency_key' => WebhookEvent::keyFor('gumroad', 'sale', 'sale_1'),
        'payload' => ['sale_id' => 'sale_1', 'license_key' => 'SECRET-LICENSE-9999'],
        'signature_status' => 'absent', 'status' => 'failed', 'error' => 'Timeout',
    ]);

    $this->actingAs($this->admin)->get(route('webhook-events.show', $event))->assertOk()->assertSee('sale_1')->assertDontSee('SECRET-LICENSE-9999');

    $this->actingAs($this->admin)->post(route('webhook-events.retry', $event))->assertRedirect();
    expect($event->fresh()->status)->toBe('pending');
    Queue::assertPushed(ProcessGumroadWebhook::class);
});

it('only retries rejected events when they can be verified with the API', function () {
    Queue::fake();
    config(['services.gumroad.access_token' => null]);
    $event = WebhookEvent::create([
        'provider' => 'gumroad', 'resource_name' => 'sale', 'external_id' => 'sale_2',
        'idempotency_key' => WebhookEvent::keyFor('gumroad', 'sale', 'sale_2'),
        'payload' => ['sale_id' => 'sale_2'], 'signature_status' => 'invalid', 'status' => 'rejected',
    ]);

    $this->actingAs($this->admin)->post(route('webhook-events.retry', $event))->assertRedirect();
    expect($event->fresh()->status)->toBe('rejected');
    Queue::assertNothingPushed();
});

it('shows Gumroad configuration without exposing secrets and saves product mapping', function () {
    config(['services.gumroad.webhook_token' => 'tok', 'services.gumroad.signing_secret' => 'very-secret-signing-value', 'services.gumroad.access_token' => null]);
    $product = Product::factory()->create();
    $order = Order::factory()->create(['needs_attention' => true]);
    $order->items()->create(['name' => 'Waiting', 'gumroad_product_id' => 'mapped==', 'unit_price_cents' => 100]);

    $this->actingAs($this->admin)->get(route('gumroad.index'))->assertOk()
        ->assertSee(route('webhooks.gumroad', ['token' => 'tok']))
        ->assertDontSee('very-secret-signing-value');

    $this->actingAs($this->admin)->put(route('gumroad.mapping'), [
        'products' => [$product->id => ['gumroad_product_id' => 'mapped==', 'gumroad_url' => 'https://lamlab.gumroad.com/l/x']],
    ])->assertRedirect(route('gumroad.index'));

    expect($product->fresh()->gumroad_product_id)->toBe('mapped==')
        ->and(OrderItem::sole()->product_id)->toBe($product->id)
        ->and($order->fresh()->needs_attention)->toBeFalse();

    $second = Product::factory()->create();
    $this->actingAs($this->admin)->put(route('gumroad.mapping'), [
        'products' => [$product->id => ['gumroad_product_id' => 'dup=='], $second->id => ['gumroad_product_id' => 'dup==']],
    ])->assertSessionHasErrors('products');
});

it('aggregates gross, refunds and net revenue excluding test purchases', function () {
    $product = Product::factory()->create(['name' => 'Analytics Product']);
    $make = function (array $attributes) use ($product) {
        $order = Order::factory()->create($attributes);
        $order->items()->create(['product_id' => $product->id, 'name' => $product->name, 'unit_price_cents' => $attributes['amount_cents'] ?? 4900]);
    };

    $make(['amount_cents' => 10000, 'gumroad_fee_cents' => 1000]);
    $make(['amount_cents' => 5000, 'status' => Order::STATUS_REFUNDED, 'refunded_amount_cents' => 5000, 'gumroad_fee_cents' => 500]);
    $make(['amount_cents' => 4000, 'status' => Order::STATUS_PARTIALLY_REFUNDED, 'refunded_amount_cents' => 1000, 'gumroad_fee_cents' => 400]);
    $make(['amount_cents' => 99999, 'is_test' => true]);
    $make(['amount_cents' => 7777, 'purchased_at' => now()->subDays(60)]);

    $summary = SalesAnalytics::forRange('30d')->summary();

    expect($summary['orders'])->toBe(3)
        ->and($summary['gross'])->toBe(19000)
        ->and($summary['refunds'])->toBe(6000)
        ->and($summary['net'])->toBe(13000)
        ->and($summary['fees'])->toBe(1900)
        ->and($summary['successful'])->toBe(2)
        ->and($summary['refunded_orders'])->toBe(1);

    $performance = SalesAnalytics::forRange('30d')->productPerformance();
    expect($performance->first()->name)->toBe('Analytics Product')->and($performance->first()->units)->toBe(3);

    $series = SalesAnalytics::forRange('7d')->series();
    expect($series['labels'])->toHaveCount(7)->and(array_sum($series['gross']))->toBe(190.0);
});

it('shows commerce analytics only to staff allowed to see orders', function () {
    Order::factory()->create(['amount_cents' => 12300]);

    $this->actingAs($this->admin)->get(route('dashboard'))->assertOk()->assertSee('Gross sales')->assertSee('$123');
    $this->actingAs($this->admin)->get(route('dashboard', ['range' => 'custom', 'from' => now()->subDays(3)->toDateString(), 'to' => now()->toDateString()]))->assertOk();

    [$user, $role] = staffWithRole('user');
    $this->actingAs($user)->withSession(['role' => $role])->get(route('dashboard'))->assertOk()->assertDontSee('Gross sales');
});
