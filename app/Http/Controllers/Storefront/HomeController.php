<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\Testimonial;
use App\Settings\GeneralSettings;
use App\Settings\HomepageSettings;
use App\Settings\SeoSettings;
use App\Support\Seo;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    public function index(HomepageSettings $homepage, SeoSettings $seoSettings, GeneralSettings $store)
    {
        $with = ['media', 'categories:id,name,slug'];

        $featured = Product::published()->featured()->with($with)->orderBy('sort_order')->latest('published_at')->limit(6)->get();
        $latest = Product::published()->with($with)->latest('published_at')->limit(6)->get();

        $bestSellers = Product::published()->with($with)
            ->withCount(['orderItems as sales_count' => fn (Builder $q) => $q->whereHas('order', Order::successfulSaleConstraint())])
            ->having('sales_count', '>', 0)
            ->orderByDesc('sales_count')
            ->limit(4)
            ->get();

        $categories = Category::active()->whereNull('parent_id')->ordered()->with('media')
            ->withCount(['products' => Product::publishedConstraint()])
            ->having('products_count', '>', 0)
            ->limit(8)
            ->get();

        $collections = ProductCollection::published()->where('is_featured', true)->orderBy('sort_order')
            ->with(['products' => fn ($q) => $q->published()->with($with)])
            ->limit(3)
            ->get()
            ->filter(fn ($collection) => $collection->products->isNotEmpty());

        $bundles = Bundle::published()->with(['media', 'products' => fn ($q) => $q->published()->with('media')])->orderByDesc('is_featured')->orderBy('sort_order')->limit(3)->get();

        $testimonials = $homepage->show_testimonials
            ? Testimonial::published()->with('product:id,name,slug')->orderBy('sort_order')->limit(6)->get()
            : collect();

        $seo = Seo::make(null, $seoSettings->default_description)
            ->canonical(route('storefront.home'))
            ->schema(array_filter([
                '@type' => 'Organization',
                'name' => $store->brand_name,
                'url' => route('storefront.home'),
                'logo' => asset('img/logo.svg'),
                'sameAs' => array_values($store->social_links) ?: null,
            ]))
            ->schema([
                '@type' => 'WebSite',
                'name' => $store->brand_name,
                'url' => route('storefront.home'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => route('storefront.products.index') . '?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ]);

        return view('storefront.home', compact('homepage', 'featured', 'latest', 'bestSellers', 'categories', 'collections', 'bundles', 'testimonials', 'seo'));
    }
}
