<?php

use App\Models\Bundle;
use App\Models\Category;
use App\Models\DailyStat;
use App\Models\Discount;
use App\Models\Faq;
use App\Models\Order;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\Tag;
use App\Models\Testimonial;

it('renders the homepage with featured products and no fabricated content', function () {
    $featured = Product::factory()->published()->create(['name' => 'Consultant Management System', 'is_featured' => true]);
    Product::factory()->create(['name' => 'Secret Draft Product']);

    $this->get('/')->assertOk()
        ->assertSee('Consultant Management System')
        ->assertDontSee('Secret Draft Product')
        ->assertDontSee('What customers say')
        ->assertSee('application/ld+json', false);
});

it('shows a coming-soon state when no products are published', function () {
    $this->get('/')->assertOk()->assertSee('Our first products are almost ready');
});

it('shows genuine testimonials only when published', function () {
    Testimonial::factory()->create(['quote' => 'Saved us weeks of work.', 'is_published' => true]);
    Testimonial::factory()->create(['quote' => 'Hidden quote', 'is_published' => false]);

    $this->get('/')->assertOk()->assertSee('Saved us weeks of work.')->assertDontSee('Hidden quote');
});

it('lists only published products with search, category and tag filters', function () {
    $category = Category::factory()->create(['name' => 'Dashboards', 'slug' => 'dashboards']);
    $tag = Tag::factory()->create(['name' => 'tailwind', 'slug' => 'tailwind']);
    $match = Product::factory()->published()->create(['name' => 'Newsletter Operator Dashboard']);
    $match->categories()->attach($category);
    $match->tags()->attach($tag);
    Product::factory()->published()->create(['name' => 'Real Estate Listing Hub']);
    Product::factory()->create(['name' => 'Unpublished Dashboard']);

    $this->get('/products')->assertOk()->assertSee('Newsletter Operator Dashboard')->assertSee('Real Estate Listing Hub')->assertDontSee('Unpublished Dashboard');
    $this->get('/products?q=newsletter')->assertOk()->assertSee('Newsletter Operator Dashboard')->assertDontSee('Real Estate Listing Hub');
    $this->get('/products?category=dashboards')->assertOk()->assertSee('Newsletter Operator Dashboard')->assertDontSee('Real Estate Listing Hub');
    $this->get('/products?tag=tailwind')->assertOk()->assertSee('Newsletter Operator Dashboard')->assertDontSee('Real Estate Listing Hub');
    $this->get('/products?q=zzzz-nothing')->assertOk()->assertSee('No products match');
    $this->get('/categories/dashboards')->assertOk()->assertSee('Newsletter Operator Dashboard');
    $this->get('/tags/tailwind')->assertOk()->assertSee('Newsletter Operator Dashboard');
    $this->get('/categories/does-not-exist')->assertNotFound();
});

it('sorts products by price, newest and popularity', function () {
    $cheap = Product::factory()->published()->create(['name' => 'Cheap Kit', 'price_cents' => 1900, 'published_at' => now()->subDays(5)]);
    $pricey = Product::factory()->published()->create(['name' => 'Pricey Kit', 'price_cents' => 19900, 'published_at' => now()->subDay()]);
    $saleItem = Product::factory()->published()->create(['name' => 'Sale Kit', 'price_cents' => 29900, 'sale_price_cents' => 900, 'published_at' => now()->subDays(3)]);
    customerOwning($pricey);

    expect($this->get('/products?sort=price_asc')->getContent())->toMatch('/Sale Kit.*Cheap Kit.*Pricey Kit/s');
    expect($this->get('/products?sort=price_desc')->getContent())->toMatch('/Pricey Kit.*Cheap Kit.*Sale Kit/s');
    expect($this->get('/products?sort=newest')->getContent())->toMatch('/Pricey Kit.*Sale Kit.*Cheap Kit/s');
    expect($this->get('/products?sort=popular')->getContent())->toMatch('/Pricey Kit.*(Cheap|Sale) Kit/s');
});

it('renders a product page with accurate SEO metadata and structured data', function () {
    $product = Product::factory()->published()->create([
        'name' => 'SaaS Founder Boilerplate',
        'price_cents' => 14900,
        'meta_description' => 'Ship your SaaS faster.',
        'faqs' => [['question' => 'Does it include billing?', 'answer' => 'Yes, via Stripe.']],
        'license_name' => 'Single project license',
    ]);

    $response = $this->get($product->url())->assertOk()
        ->assertSee('<title>SaaS Founder Boilerplate — LamLab</title>', false)
        ->assertSee('<meta name="description" content="Ship your SaaS faster.">', false)
        ->assertSee('<link rel="canonical" href="' . $product->url() . '">', false)
        ->assertSee('<meta property="og:type" content="product">', false)
        ->assertSee('Single project license')
        ->assertSee('Does it include billing?')
        ->assertSee('$149');

    $content = $response->getContent();
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $content, $matches);
    $schemas = collect($matches[1])->map(fn ($json) => json_decode($json, true));
    $productSchema = $schemas->firstWhere('@type', 'Product');

    expect($productSchema['name'])->toBe('SaaS Founder Boilerplate')
        ->and($productSchema['offers']['price'])->toBe('149.00')
        ->and($productSchema['offers']['priceCurrency'])->toBe('USD')
        ->and($productSchema)->not->toHaveKey('aggregateRating')
        ->and($schemas->pluck('@type')->all())->toContain('BreadcrumbList', 'FAQPage');
});

it('hides unpublished products from guests but lets staff preview them', function () {
    $draft = Product::factory()->create(['name' => 'Work In Progress']);

    $this->get($draft->url())->assertNotFound();
    $this->actingAs(superAdmin())->get($draft->url())->assertOk()->assertSee('Preview')->assertSee('noindex', false);
});

it('records first-party product views but not for bots or staff', function () {
    $product = Product::factory()->published()->create();

    $this->get($product->url());
    $this->get($product->url(), ['User-Agent' => 'Googlebot/2.1']);
    $this->actingAs(superAdmin())->get($product->url());

    expect(DailyStat::sole()->views)->toBe(1);
});

it('validates discount codes on the server and shows the discounted price', function () {
    $product = Product::factory()->published()->create(['price_cents' => 10000]);
    Discount::factory()->create(['code' => 'SAVE25', 'type' => 'percent', 'value' => 25]);
    Discount::factory()->create(['code' => 'OLDCODE', 'ends_at' => now()->subDay()]);

    $this->get($product->url() . '?code=save25')->assertOk()->assertSee('$75')->assertSee('Code applied');
    $this->get($product->url() . '?code=OLDCODE')->assertOk()->assertSee('This code has expired.')->assertSee('$100');
    $this->get($product->url() . '?code=NOPE')->assertOk()->assertSee('This discount code is not valid.');
});

it('redirects to Gumroad checkout with the discount applied without creating an order', function () {
    $product = Product::factory()->published()->create(['gumroad_url' => 'https://lamlab.gumroad.com/l/saas']);
    Discount::factory()->create(['code' => 'SAVE25']);

    $this->get(route('storefront.checkout.product', ['slug' => $product->slug, 'code' => 'save25']))
        ->assertRedirect('https://lamlab.gumroad.com/l/saas/SAVE25?wanted=true');

    $this->get(route('storefront.checkout.product', ['slug' => $product->slug, 'code' => 'INVALID']))
        ->assertRedirect('https://lamlab.gumroad.com/l/saas?wanted=true');

    expect(Order::count())->toBe(0)
        ->and(DailyStat::sole()->checkout_clicks)->toBe(2);
});

it('does not send buyers to checkout for unpublished or unmapped products', function () {
    $draft = Product::factory()->create(['gumroad_url' => 'https://lamlab.gumroad.com/l/draft']);
    $this->get(route('storefront.checkout.product', $draft->slug))->assertNotFound();

    $unmapped = Product::factory()->published()->create(['gumroad_url' => null]);
    $this->get(route('storefront.checkout.product', $unmapped->slug))->assertRedirect($unmapped->url());
    $this->get($unmapped->url())->assertSee('Not available for purchase yet');
});

it('renders bundles with savings and bundle checkout', function () {
    [$a, $b] = Product::factory()->published()->count(2)->create(['price_cents' => 5000]);
    $bundle = Bundle::factory()->published()->create(['name' => 'Founder Pack', 'price_cents' => 7900, 'gumroad_url' => 'https://lamlab.gumroad.com/l/pack']);
    $bundle->products()->attach([$a->id => ['sort_order' => 0], $b->id => ['sort_order' => 1]]);

    $this->get('/bundles')->assertOk()->assertSee('Founder Pack')->assertSee('Save $21');
    $this->get($bundle->url())->assertOk()->assertSee('$79')->assertSee($a->name);
    $this->get($a->url())->assertOk()->assertSee('Save with a bundle');
    $this->get(route('storefront.checkout.bundle', $bundle->slug))->assertRedirect('https://lamlab.gumroad.com/l/pack?wanted=true');
});

it('renders collections, blog, FAQ and published pages', function () {
    $product = Product::factory()->published()->create(['name' => 'Collection Item']);
    $collection = ProductCollection::factory()->create(['name' => 'Start here', 'slug' => 'start-here']);
    $collection->products()->attach($product, ['sort_order' => 0]);
    $post = Post::factory()->create(['title' => 'Launch notes']);
    Faq::factory()->create(['question' => 'Do you offer refunds?']);
    Page::factory()->create(['title' => 'About LamLab', 'slug' => 'about', 'body' => 'We build products.']);
    Page::factory()->create(['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'is_published' => false]);

    $this->get('/collections/start-here')->assertOk()->assertSee('Collection Item');
    $this->get('/blog')->assertOk()->assertSee('Launch notes');
    $this->get($post->url())->assertOk()->assertSee('Launch notes')->assertSee('"@type":"Article"', false);
    $this->get('/faq')->assertOk()->assertSee('Do you offer refunds?')->assertSee('FAQPage', false);
    $this->get('/about')->assertOk()->assertSee('We build products.');
    $this->get('/privacy-policy')->assertNotFound();
});

it('only shows published legal pages in the footer', function () {
    Page::factory()->create(['title' => 'Terms and Conditions', 'slug' => 'terms', 'footer_group' => 'legal', 'is_published' => true]);
    Page::factory()->create(['title' => 'Refund Policy', 'slug' => 'refund-policy', 'footer_group' => 'legal', 'is_published' => false]);

    $this->get('/')->assertSee('Terms and Conditions')->assertDontSee('Refund Policy');
});

it('builds a sitemap of public URLs only', function () {
    $published = Product::factory()->published()->create();
    $draft = Product::factory()->create();
    Page::factory()->create(['slug' => 'about', 'is_published' => true]);

    $this->get('/sitemap.xml')->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee($published->url(), false)
        ->assertDontSee($draft->url(), false)
        ->assertSee(url('/about'), false);
});

it('serves robots.txt that blocks private areas in production and everything elsewhere', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');

    app()->detectEnvironment(fn () => 'production');
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Disallow: /account')->assertSee('Sitemap: ' . route('storefront.sitemap'));
});

it('adds security headers and keeps private areas out of search engines', function () {
    $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $this->get('/account/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    $this->actingAs(superAdmin())->get('/admin/dashboard')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('escapes admin-authored markdown so it cannot inject scripts', function () {
    $product = Product::factory()->published()->create([
        'description' => "Safe text <script>alert('xss')</script> [click](javascript:alert(1))",
        'name' => 'XSS <b>Test</b>',
    ]);

    $this->get($product->url())->assertOk()
        ->assertDontSee("<script>alert('xss')</script>", false)
        ->assertDontSee('javascript:alert(1)', false)
        ->assertDontSee('XSS <b>Test</b>', false);
});
