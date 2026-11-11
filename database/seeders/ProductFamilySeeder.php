<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Optional: creates LamLab's launch product families as unpublished drafts so
 * they can be completed in the admin panel. No prices or descriptions are
 * invented. Run with: php artisan db:seed --class=ProductFamilySeeder
 */
class ProductFamilySeeder extends Seeder
{
    private const CATEGORIES = [
        'business-systems' => 'Business Systems',
        'saas-boilerplates' => 'SaaS Boilerplates',
        'website-templates' => 'Website Templates',
        'dashboards' => 'Dashboards',
        'ui-ux-assets' => 'UI/UX Assets',
    ];

    private const FAMILIES = [
        'Solopreneur Operations Template' => ['business-systems'],
        'SaaS Founder Boilerplate' => ['saas-boilerplates'],
        'Creative Agency Portfolio Grid' => ['website-templates'],
        'Ghostwriter Copywriting OS' => ['business-systems'],
        'Real Estate Listing Hub' => ['website-templates'],
        'E-commerce Brand Growth Vault' => ['business-systems'],
        'Consultant Management System' => ['business-systems'],
        'Video Editor Studio Ledger' => ['business-systems'],
        'UI/UX Designer Asset Library' => ['ui-ux-assets'],
        'Newsletter Operator Dashboard' => ['dashboards'],
    ];

    public function run(): void
    {
        $categories = collect(self::CATEGORIES)->map(fn ($name, $slug) => Category::firstOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]));

        foreach (self::FAMILIES as $name => $categorySlugs) {
            $product = Product::firstOrCreate(
                ['name' => $name],
                ['slug' => Product::uniqueSlug($name), 'status' => Product::STATUS_DRAFT, 'price_cents' => 0]
            );

            if ($product->wasRecentlyCreated) {
                $product->categories()->sync(collect($categorySlugs)->map(fn ($slug) => $categories[$slug]->id));
            }
        }
    }
}
