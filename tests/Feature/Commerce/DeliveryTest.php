<?php

use App\Mail\CustomerLoginLinkMail;
use App\Models\Bundle;
use App\Models\Customer;
use App\Models\CustomerCommunication;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductAsset;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('assets');
    config(['filesystems.assets_disk' => 'assets']);

    $this->product = Product::factory()->published()->create();
    Storage::disk('assets')->put('products/1/file.zip', 'zip-bytes');
    $this->asset = ProductAsset::factory()->create(['product_id' => $this->product->id, 'path' => 'products/1/file.zip', 'original_name' => 'solo-ops-v1.zip']);
});

it('lets an entitled customer download a file and logs the download', function () {
    $customer = customerOwning($this->product);

    $this->actingAs($customer, 'customer')
        ->get(route('storefront.account.download', $this->asset))
        ->assertOk()
        ->assertDownload('solo-ops-v1.zip');

    expect($this->asset->fresh()->download_count)->toBe(1)
        ->and($customer->downloadLogs()->count())->toBe(1);
});

it('hides files from customers who do not own the product', function () {
    $customer = Customer::factory()->create();

    $this->actingAs($customer, 'customer')->get(route('storefront.account.download', $this->asset))->assertNotFound();
});

it('denies downloads after a refund or when access is revoked', function (array $orderAttributes) {
    $customer = customerOwning($this->product, $orderAttributes);

    $this->actingAs($customer, 'customer')->get(route('storefront.account.download', $this->asset))->assertNotFound();
})->with([
    'refunded' => [['status' => Order::STATUS_REFUNDED]],
    'disputed' => [['status' => Order::STATUS_DISPUTED]],
    'revoked' => [['access_revoked_at' => now()]],
]);

it('keeps access after a partial refund', function () {
    $customer = customerOwning($this->product, ['status' => Order::STATUS_PARTIALLY_REFUNDED]);

    $this->actingAs($customer, 'customer')->get(route('storefront.account.download', $this->asset))->assertOk();
});

it('denies hidden files', function () {
    $customer = customerOwning($this->product);
    $this->asset->update(['is_active' => false]);

    $this->actingAs($customer, 'customer')->get(route('storefront.account.download', $this->asset))->assertNotFound();
});

it('grants bundle buyers access to every product in the bundle', function () {
    $bundle = Bundle::factory()->published()->create();
    $bundle->products()->attach($this->product->id, ['sort_order' => 0]);
    $customer = Customer::factory()->create();
    $order = Order::factory()->create(['customer_id' => $customer->id]);
    $order->items()->create(['bundle_id' => $bundle->id, 'name' => $bundle->name, 'unit_price_cents' => 7900]);

    $this->actingAs($customer->fresh(), 'customer')->get(route('storefront.account.download', $this->asset))->assertOk();
    $this->actingAs($customer->fresh(), 'customer')->get(route('storefront.account.library'))->assertOk()->assertSee($this->product->name);
});

it('blocks blocked customers', function () {
    $customer = customerOwning($this->product);
    $customer->update(['status' => Customer::STATUS_BLOCKED]);

    $this->actingAs($customer->fresh(), 'customer')->get(route('storefront.account.download', $this->asset))->assertForbidden();
});

it('redirects guests to the customer sign-in page', function () {
    $this->get(route('storefront.account.library'))->assertRedirect(route('storefront.account.login'));
    $this->get(route('storefront.account.download', $this->asset))->assertRedirect(route('storefront.account.login'));
});

it('shows owned products, license keys and orders in the library', function () {
    $customer = customerOwning($this->product, ['license_key' => 'KEY-1234-ABCD']);

    $this->actingAs($customer, 'customer')->get(route('storefront.account.library'))
        ->assertOk()
        ->assertSee($this->product->name)
        ->assertSee($customer->orders()->first()->reference)
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    $this->actingAs($customer, 'customer')->get(route('storefront.account.product', $this->product->slug))
        ->assertOk()
        ->assertSee('KEY-1234-ABCD')
        ->assertSee('Source files');
});

it('does not show products the customer does not own', function () {
    $other = Product::factory()->published()->create();
    $customer = customerOwning($this->product);

    $this->actingAs($customer, 'customer')->get(route('storefront.account.product', $other->slug))->assertNotFound();
});

it('emails a one-time sign-in link to customers with purchases', function () {
    Mail::fake();
    $customer = customerOwning($this->product);

    $this->post(route('storefront.account.send-link'), ['email' => strtoupper($customer->email)])
        ->assertRedirect(route('storefront.account.login'))
        ->assertSessionHas('status');

    Mail::assertSent(CustomerLoginLinkMail::class, fn ($mail) => $mail->hasTo($customer->email));
    expect(CustomerCommunication::sole())->type->toBe('login_link')->status->toBe('sent');
});

it('gives the same response for unknown emails without sending mail', function () {
    Mail::fake();

    $this->post(route('storefront.account.send-link'), ['email' => 'nobody@example.com'])
        ->assertRedirect(route('storefront.account.login'))
        ->assertSessionHas('status');

    Mail::assertNothingSent();
});

it('signs in with a single-use token and only on POST', function () {
    $customer = customerOwning($this->product);
    $token = $customer->issueLoginToken(30);

    // Link scanners following the GET link must not consume the token.
    $this->get(route('storefront.account.authenticate', ['customer' => $customer->id, 'token' => $token]))->assertOk()->assertSee('Continue to my library');
    $this->assertGuest('customer');

    $this->post(route('storefront.account.authenticate.submit', ['customer' => $customer->id, 'token' => $token]))
        ->assertRedirect(route('storefront.account.library'));
    $this->assertAuthenticatedAs($customer, 'customer');

    auth('customer')->logout();
    $this->post(route('storefront.account.authenticate.submit', ['customer' => $customer->id, 'token' => $token]))
        ->assertRedirect(route('storefront.account.login'));
    $this->assertGuest('customer');
});

it('rejects expired or wrong sign-in tokens', function () {
    $customer = customerOwning($this->product);
    $token = $customer->issueLoginToken(30);

    $this->post(route('storefront.account.authenticate.submit', ['customer' => $customer->id, 'token' => 'wrong']))->assertRedirect(route('storefront.account.login'));

    $this->travel(31)->minutes();
    $this->post(route('storefront.account.authenticate.submit', ['customer' => $customer->id, 'token' => $token]))->assertRedirect(route('storefront.account.login'));
    $this->assertGuest('customer');
});

it('rate limits sign-in link requests', function () {
    Mail::fake();

    foreach (range(1, 5) as $i) {
        $this->post(route('storefront.account.send-link'), ['email' => "person{$i}@example.com"])->assertRedirect();
    }

    $this->post(route('storefront.account.send-link'), ['email' => 'person6@example.com'])->assertStatus(429);
});

it('keeps staff and customer sessions separate', function () {
    $customer = customerOwning($this->product);

    $this->actingAs($customer, 'customer');
    auth()->shouldUse('web');

    $this->get('/admin/dashboard')->assertRedirect('/login');
});
