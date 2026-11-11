<?php

use App\Models\Bundle;
use App\Models\Category;
use App\Models\ContactEnquiry;
use App\Models\Discount;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebhookEvent;
use Database\Seeders\DatabaseSeeder;

it('renders every admin screen for an administrator', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('userid', 'superadmin')->first();

    $product = Product::factory()->published()->create();
    $bundle = Bundle::factory()->create();
    $bundle->products()->attach($product, ['sort_order' => 0]);
    $category = Category::factory()->create();
    $collection = ProductCollection::factory()->create();
    $discount = Discount::factory()->create();
    $customer = customerOwning($product);
    $order = Order::first();
    $event = WebhookEvent::create(['provider' => 'gumroad', 'resource_name' => 'sale', 'external_id' => 's1', 'idempotency_key' => WebhookEvent::keyFor('gumroad', 'sale', 's1'), 'payload' => ['sale_id' => 's1'], 'signature_status' => 'absent', 'status' => 'processed', 'order_id' => $order->id]);
    $faq = Faq::factory()->create();
    $post = Post::factory()->create();
    $testimonial = Testimonial::factory()->create();
    $enquiry = ContactEnquiry::factory()->create();
    NewsletterSubscriber::factory()->create();
    $page = Page::first();

    $urls = [
        route('dashboard'),
        route('products.index'), route('products.create'), route('products.show', $product), route('products.edit', $product),
        route('categories.index'), route('categories.create'), route('categories.edit', $category),
        route('tags.index'),
        route('bundles.index'), route('bundles.create'), route('bundles.edit', $bundle),
        route('collections.index'), route('collections.create'), route('collections.edit', $collection),
        route('orders.index'), route('orders.show', $order),
        route('customers.index'), route('customers.show', $customer),
        route('discounts.index'), route('discounts.create'), route('discounts.edit', $discount),
        route('webhook-events.index'), route('webhook-events.show', $event),
        route('gumroad.index'),
        route('pages.index'), route('pages.create'), route('pages.edit', $page),
        route('faqs.index'), route('faqs.create'), route('faqs.edit', $faq),
        route('posts.index'), route('posts.create'), route('posts.edit', $post),
        route('testimonials.index'), route('testimonials.create'), route('testimonials.edit', $testimonial),
        route('enquiries.index'), route('enquiries.show', $enquiry),
        route('newsletter-subscribers.index'),
        route('settings.edit'), route('settings.edit', ['tab' => 'homepage']),
        route('users.index'), route('menus.index'), route('permissions.index'), route('user-roles.index'),
    ];

    foreach ($urls as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }

    foreach ([route('products.index'), route('orders.index'), route('customers.index'), route('webhook-events.index'), route('enquiries.index'), route('newsletter-subscribers.index')] as $url) {
        $this->actingAs($admin)->getJson($url)->assertOk()->assertJsonStructure(['data', 'recordsTotal']);
    }
});

it('includes the commerce menus for administrators', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('userid', 'superadmin')->first();

    $this->actingAs($admin)->get(route('dashboard'))->assertOk()
        ->assertSee('Catalog')->assertSee('Sales')->assertSee('Engagement')->assertSee('Content');
});

it('keeps the log viewer and API docs private in production', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get('/log-viewer')->assertForbidden();
    $this->get('/docs/api')->assertForbidden();

    [$user, $role] = staffWithRole('user');
    $this->actingAs($user)->withSession(['role' => $role])->get('/docs/api')->assertForbidden();

    $this->actingAs(superAdmin())->get('/docs/api')->assertOk();
});
