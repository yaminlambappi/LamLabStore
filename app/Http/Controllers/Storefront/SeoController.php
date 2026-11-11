<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = Cache::remember('storefront:sitemap', now()->addHour(), function () {
            $urls = collect([
                ['loc' => route('storefront.home'), 'priority' => '1.0'],
                ['loc' => route('storefront.products.index'), 'priority' => '0.9'],
                ['loc' => route('storefront.bundles.index'), 'priority' => '0.7'],
                ['loc' => route('storefront.faq'), 'priority' => '0.5'],
                ['loc' => route('storefront.contact'), 'priority' => '0.4'],
            ]);

            if (Post::published()->exists()) {
                $urls->push(['loc' => route('storefront.blog.index'), 'priority' => '0.6']);
            }

            $add = fn ($items, string $priority) => $items->each(fn ($item) => $urls->push([
                'loc' => $item->url(),
                'lastmod' => $item->updated_at?->toAtomString(),
                'priority' => $priority,
            ]));

            $add(Product::published()->get(['id', 'slug', 'updated_at']), '0.9');
            $add(Bundle::published()->get(['id', 'slug', 'updated_at']), '0.8');
            $add(Category::active()->whereHas('products', Product::publishedConstraint())->get(['id', 'slug', 'updated_at']), '0.7');
            $add(ProductCollection::published()->get(['id', 'slug', 'updated_at']), '0.6');
            $add(Page::published()->get(['id', 'slug', 'updated_at']), '0.4');
            $add(Post::published()->get(['id', 'slug', 'updated_at']), '0.6');

            return view('storefront.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Allow: /',
                'Disallow: /admin',
                'Disallow: /account',
                'Disallow: /checkout',
                'Disallow: /thank-you',
                'Disallow: /login',
                'Disallow: /webhooks',
                'Disallow: /newsletter',
                '',
                'Sitemap: ' . route('storefront.sitemap'),
            ]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
