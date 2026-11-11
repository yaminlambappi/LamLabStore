<?php

use App\Jobs\SendProductUpdateNotifications;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductAsset;
use App\Models\ProductCollection;
use App\Models\ProductVersion;
use App\Models\Tag;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = superAdmin();
});

function productPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'SaaS Founder Boilerplate',
        'tagline' => 'Launch faster',
        'short_description' => 'A production-ready starting point.',
        'description' => "## Overview\n\nEverything you need.",
        'status' => 'draft',
        'price' => '149.00',
        'features' => "Auth\n- Billing\nTeams",
        'technologies' => "Laravel\nTailwind CSS",
        'faqs' => [['question' => 'Is it documented?', 'answer' => 'Yes.'], ['question' => '', 'answer' => '']],
        'tags' => 'laravel, saas, Laravel',
    ], $overrides);
}

it('requires authentication and permission for product management', function () {
    $this->get(route('products.index'))->assertRedirect('/login');

    [$user, $role] = staffWithRole('user');
    $this->actingAs($user)->withSession(['role' => $role])->get(route('products.index'))->assertStatus(401);
    $this->actingAs($user)->withSession(['role' => $role])->post(route('products.store'), productPayload())->assertStatus(401);
    expect(Product::count())->toBe(0);
});

it('creates a product with categories, tags, lists and FAQs', function () {
    $category = Category::factory()->create();

    $this->actingAs($this->admin)->post(route('products.store'), productPayload(['categories' => [$category->id]]))->assertRedirect();

    $product = Product::with('categories', 'tags')->sole();
    expect($product->slug)->toBe('saas-founder-boilerplate')
        ->and($product->price_cents)->toBe(14900)
        ->and($product->features)->toBe(['Auth', 'Billing', 'Teams'])
        ->and($product->faqs)->toHaveCount(1)
        ->and($product->tags->pluck('slug')->all())->toEqualCanonicalizing(['laravel', 'saas'])
        ->and($product->categories->pluck('id')->all())->toBe([$category->id])
        ->and($product->created_by)->toBe($this->admin->id);
});

it('validates product input', function () {
    $this->actingAs($this->admin)->post(route('products.store'), productPayload(['name' => '', 'price' => '-1', 'preview_url' => 'javascript:alert(1)', 'sale_price' => '500']))
        ->assertSessionHasErrors(['name', 'price', 'preview_url', 'sale_price']);
});

it('requires a Gumroad URL before publishing', function () {
    $this->actingAs($this->admin)->post(route('products.store'), productPayload(['status' => 'published']))->assertSessionHasErrors('gumroad_url');

    $this->actingAs($this->admin)->post(route('products.store'), productPayload(['status' => 'published', 'gumroad_url' => 'https://lamlab.gumroad.com/l/saas']))->assertRedirect();
    expect(Product::sole()->isPublished())->toBeTrue();
});

it('schedules products and publishes them when due', function () {
    $this->actingAs($this->admin)->post(route('products.store'), productPayload([
        'status' => 'scheduled',
        'published_at' => now()->addDay()->format('Y-m-d H:i'),
        'gumroad_url' => 'https://lamlab.gumroad.com/l/saas',
    ]))->assertRedirect();

    $product = Product::sole();
    expect($product->status)->toBe('scheduled')->and($product->isPublished())->toBeFalse();

    $this->travel(2)->days();
    expect(Product::published()->count())->toBe(1);

    $this->artisan('catalog:publish-scheduled')->assertSuccessful();
    expect($product->fresh()->status)->toBe('published');
});

it('keeps slugs unique', function () {
    Product::factory()->create(['slug' => 'saas-founder-boilerplate']);

    $this->actingAs($this->admin)->post(route('products.store'), productPayload())->assertRedirect();
    expect(Product::latest('id')->first()->slug)->toBe('saas-founder-boilerplate-2');

    $this->actingAs($this->admin)->post(route('products.store'), productPayload(['slug' => 'saas-founder-boilerplate']))->assertSessionHasErrors('slug');
});

it('updates, duplicates and archives a product', function () {
    $product = Product::factory()->published()->create();

    $this->actingAs($this->admin)->put(route('products.update', $product), productPayload(['name' => 'Renamed', 'slug' => $product->slug, 'status' => 'published', 'gumroad_url' => $product->gumroad_url]))->assertRedirect();
    expect($product->fresh()->name)->toBe('Renamed');

    $this->actingAs($this->admin)->post(route('products.duplicate', $product))->assertRedirect();
    $copy = Product::latest('id')->first();
    expect($copy->status)->toBe('draft')->and($copy->gumroad_url)->toBeNull()->and($copy->name)->toBe('Renamed (copy)');

    $this->actingAs($this->admin)->post(route('products.archive', $product))->assertRedirect();
    expect($product->fresh()->status)->toBe('archived')->and($product->fresh()->isPublished())->toBeFalse();
});

it('refuses to delete products that have orders', function () {
    $product = Product::factory()->create();
    customerOwning($product);

    $this->actingAs($this->admin)->delete(route('products.destroy', $product))->assertRedirect();
    expect(Product::find($product->id))->not->toBeNull();

    $unsold = Product::factory()->create();
    $this->actingAs($this->admin)->delete(route('products.destroy', $unsold))->assertRedirect(route('products.index'));
    expect(Product::find($unsold->id))->toBeNull();
});

it('renders the product list, management page and form', function () {
    $product = Product::factory()->published()->create();

    $this->actingAs($this->admin)->get(route('products.index'))->assertOk();
    $this->actingAs($this->admin)->getJson(route('products.index'))->assertOk()->assertJsonPath('recordsTotal', 1);
    $this->actingAs($this->admin)->get(route('products.show', $product))->assertOk()->assertSee($product->name);
    $this->actingAs($this->admin)->get(route('products.edit', $product))->assertOk();
    $this->actingAs($this->admin)->get(route('products.create'))->assertOk();
});

it('stores uploaded product files privately under random names', function () {
    Storage::fake('assets');
    config(['filesystems.assets_disk' => 'assets']);
    $product = Product::factory()->create();

    $this->actingAs($this->admin)->post(route('product-assets.store', $product), [
        'file' => UploadedFile::fake()->createWithContent('My Template v1.zip', "PK\x03\x04" . str_repeat('x', 200)),
        'type' => 'package',
        'title' => 'Source files',
        'is_active' => '1',
    ])->assertRedirect();

    $asset = ProductAsset::sole();
    expect($asset->original_name)->toBe('My Template v1.zip')
        ->and($asset->path)->toStartWith("products/{$product->id}/")
        ->and($asset->path)->not->toContain('My Template')
        ->and($asset->checksum)->toHaveLength(64);
    Storage::disk('assets')->assertExists($asset->path);

    $this->actingAs($this->admin)->get(route('product-assets.download', [$product, $asset]))->assertOk();
});

it('rejects executable and disallowed uploads', function () {
    Storage::fake('assets');
    $product = Product::factory()->create();

    $this->actingAs($this->admin)->post(route('product-assets.store', $product), [
        'file' => UploadedFile::fake()->createWithContent('shell.php', '<?php system($_GET["c"]);'),
        'type' => 'package', 'title' => 'Bad',
    ])->assertSessionHasErrors('file');

    // A real temp file, so the MIME type is detected from content (as for genuine uploads).
    $path = tempnam(sys_get_temp_dir(), 'upl');
    file_put_contents($path, "<?php\nsystem(\$_GET['c']);\n");
    $this->actingAs($this->admin)->post(route('product-assets.store', $product), [
        'file' => new UploadedFile($path, 'fake.zip', null, null, true),
        'type' => 'package', 'title' => 'Disguised',
    ])->assertSessionHasErrors('file');

    expect(ProductAsset::count())->toBe(0);
});

it('replaces a product file and removes the old one', function () {
    Storage::fake('assets');
    config(['filesystems.assets_disk' => 'assets']);
    $product = Product::factory()->create();
    Storage::disk('assets')->put('products/old.zip', 'old');
    $asset = ProductAsset::factory()->create(['product_id' => $product->id, 'path' => 'products/old.zip']);

    $this->actingAs($this->admin)->put(route('product-assets.update', [$product, $asset]), [
        'file' => UploadedFile::fake()->createWithContent('v2.zip', "PK\x03\x04new"),
        'type' => 'package', 'title' => 'Source files v2', 'is_active' => '1',
    ])->assertRedirect();

    $asset->refresh();
    expect($asset->title)->toBe('Source files v2')->and($asset->original_name)->toBe('v2.zip');
    Storage::disk('assets')->assertMissing('products/old.zip');
    Storage::disk('assets')->assertExists($asset->path);
});

it('manages versions and sends update notifications only once', function () {
    Queue::fake();
    $product = Product::factory()->create();

    $this->actingAs($this->admin)->post(route('product-versions.store', $product), ['version' => '1.1.0', 'release_notes' => 'New pages', 'make_current' => '1'])->assertRedirect();
    $version = ProductVersion::sole();
    expect($product->fresh()->current_version)->toBe('1.1.0');

    $this->actingAs($this->admin)->post(route('product-versions.store', $product), ['version' => '1.1.0'])->assertSessionHasErrors('version');

    $this->actingAs($this->admin)->post(route('product-versions.notify', [$product, $version]))->assertRedirect();
    Queue::assertPushed(SendProductUpdateNotifications::class, 1);

    $version->update(['notified_at' => now()]);
    $this->actingAs($this->admin)->post(route('product-versions.notify', [$product, $version]))->assertRedirect();
    Queue::assertPushed(SendProductUpdateNotifications::class, 1);
});

it('emails product updates to entitled customers', function () {
    \Illuminate\Support\Facades\Mail::fake();
    $product = Product::factory()->published()->create();
    $owner = customerOwning($product);
    customerOwning($product, ['status' => Order::STATUS_REFUNDED]);
    $version = ProductVersion::factory()->create(['product_id' => $product->id, 'version' => '2.0.0']);

    (new SendProductUpdateNotifications($version->id))->handle(app(\App\Services\Commerce\EntitlementService::class), app(\App\Services\CustomerMailer::class));

    \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\ProductUpdateMail::class, 1);
    \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\ProductUpdateMail::class, fn ($mail) => $mail->hasTo($owner->email));
    expect($version->fresh()->notified_at)->not->toBeNull();
});

it('uploads, reorders and removes gallery images', function () {
    Storage::fake('public');
    $product = Product::factory()->create();

    $this->actingAs($this->admin)->post(route('product-images.store', $product), [
        'images' => [UploadedFile::fake()->image('one.png', 800, 600), UploadedFile::fake()->image('two.jpg', 800, 600)],
    ])->assertRedirect();

    $media = $product->fresh()->getMedia('gallery');
    expect($media)->toHaveCount(2);

    $this->actingAs($this->admin)->post(route('product-images.reorder', $product), ['positions' => [$media[0]->id => 2, $media[1]->id => 1]])->assertRedirect();
    expect($product->fresh()->getMedia('gallery')->first()->id)->toBe($media[1]->id);

    $this->actingAs($this->admin)->delete(route('product-images.destroy', [$product, $media[0]]))->assertRedirect();
    expect($product->fresh()->getMedia('gallery'))->toHaveCount(1);

    $other = Product::factory()->create();
    $this->actingAs($this->admin)->delete(route('product-images.destroy', [$other, $media[1]]))->assertNotFound();
});

it('manages hierarchical categories', function () {
    $this->actingAs($this->admin)->post(route('categories.store'), ['name' => 'Templates', 'is_active' => '1'])->assertRedirect();
    $parent = Category::sole();
    $this->actingAs($this->admin)->post(route('categories.store'), ['name' => 'Dashboards', 'parent_id' => $parent->id, 'is_active' => '1'])->assertRedirect();
    $child = Category::where('slug', 'dashboards')->sole();

    $this->actingAs($this->admin)->put(route('categories.update', $parent), ['name' => 'Templates', 'parent_id' => $child->id])->assertSessionHasErrors('parent_id');

    $this->actingAs($this->admin)->get(route('categories.index'))->assertOk()->assertSee('Dashboards');
    $this->actingAs($this->admin)->delete(route('categories.destroy', $parent))->assertRedirect();
    expect($child->fresh()->parent_id)->toBeNull();
});

it('manages tags', function () {
    $this->actingAs($this->admin)->post(route('tags.store'), ['name' => 'Tailwind CSS'])->assertRedirect();
    $tag = Tag::sole();
    expect($tag->slug)->toBe('tailwind-css');

    $this->actingAs($this->admin)->put(route('tags.update', $tag), ['name' => 'Tailwind', 'slug' => 'tailwind'])->assertRedirect();
    expect($tag->fresh()->slug)->toBe('tailwind');

    $this->actingAs($this->admin)->delete(route('tags.destroy', $tag))->assertRedirect();
    expect(Tag::count())->toBe(0);
});

it('manages bundles with ordered products and savings', function () {
    [$a, $b] = Product::factory()->count(2)->create(['price_cents' => 5000]);

    $this->actingAs($this->admin)->post(route('bundles.store'), ['name' => 'Starter Pack', 'price' => '79', 'status' => 'draft', 'products' => [$a->id]])->assertSessionHasErrors('products');
    $this->actingAs($this->admin)->post(route('bundles.store'), ['name' => 'Starter Pack', 'price' => '79', 'status' => 'draft', 'products' => [$b->id, $a->id]])->assertRedirect();

    $bundle = Bundle::with('products')->sole();
    expect($bundle->products->pluck('id')->all())->toBe([$b->id, $a->id])
        ->and($bundle->individualTotalCents())->toBe(10000)
        ->and($bundle->savingsCents())->toBe(2100);

    $this->actingAs($this->admin)->get(route('bundles.index'))->assertOk()->assertSee('Starter Pack');
});

it('manages curated collections', function () {
    $products = Product::factory()->count(2)->create();

    $this->actingAs($this->admin)->post(route('collections.store'), ['name' => 'Start here', 'is_published' => '1', 'is_featured' => '1', 'products' => $products->pluck('id')->all()])->assertRedirect();

    expect(ProductCollection::with('products')->sole()->products)->toHaveCount(2);
});

it('normalises and validates discount codes', function () {
    $product = Product::factory()->create();

    $this->actingAs($this->admin)->post(route('discounts.store'), ['code' => 'launch-20', 'type' => 'percent', 'value' => '20', 'applies_to_all' => '0', 'products' => [$product->id], 'is_active' => '1'])->assertRedirect();
    $discount = Discount::with('products')->sole();
    expect($discount->code)->toBe('LAUNCH20')->and($discount->products)->toHaveCount(1);

    $this->actingAs($this->admin)->post(route('discounts.store'), ['code' => 'LAUNCH20', 'type' => 'percent', 'value' => '20', 'applies_to_all' => '1'])->assertSessionHasErrors('code');
    $this->actingAs($this->admin)->post(route('discounts.store'), ['code' => 'BIG', 'type' => 'percent', 'value' => '150', 'applies_to_all' => '1'])->assertSessionHasErrors('value');

    $this->actingAs($this->admin)->post(route('discounts.store'), ['code' => 'FIVEOFF', 'type' => 'fixed', 'value' => '5.50', 'applies_to_all' => '1', 'is_active' => '1'])->assertRedirect();
    expect(Discount::where('code', 'FIVEOFF')->value('value'))->toBe(550);
});
