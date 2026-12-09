<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\Service;
use App\Support\DemoGallery;
use App\Support\OfferCatalog;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = Cache::remember('storefront:sitemap-pages', now()->addHour(), function () {
            $urls = collect([
                ['loc' => route('storefront.offers.index'), 'priority' => '0.9'],
                ['loc' => route('storefront.home'), 'priority' => '1.0'],
                ['loc' => route('storefront.faq'), 'priority' => '0.5'],
                ['loc' => route('storefront.contact'), 'priority' => '0.4'],
                ['loc' => route('storefront.services.index'), 'priority' => '0.8'],
                ['loc' => route('storefront.portfolio'), 'priority' => '0.7'],
                ['loc' => route('storefront.inquiry'), 'priority' => '0.6'],
            ]);

            $add = fn ($items, string $priority) => $items->each(fn ($item) => $urls->push([
                'loc' => $item->url(),
                'lastmod' => $item->updated_at?->toAtomString(),
                'priority' => $priority,
            ]));

            $add(Page::published()->get(['id', 'slug', 'updated_at']), '0.4');

            $add(Service::published()->get(['id', 'slug', 'updated_at']), '0.8');
            $add(PortfolioProject::published()->get(['id', 'slug', 'updated_at']), '0.7');

            return $urls->all();
        });

        if (config('storefront_launch.insights_enabled')) {
            $posts = Post::published()->get(['slug', 'updated_at']);
            if ($posts->isNotEmpty()) {
                $urls[] = ['loc' => route('storefront.blog.index'), 'priority' => '0.6'];
                foreach ($posts as $post) {
                    $urls[] = ['loc' => $post->url(), 'priority' => '0.6', 'lastmod' => $post->updated_at?->toAtomString()];
                }
            }
        }

        foreach (array_keys(OfferCatalog::pages()) as $slug) {
            $urls[] = ['loc' => route('storefront.offers.show', $slug), 'priority' => '0.8'];
        }

        if (DemoGallery::clips() !== []) {
            $urls[] = ['loc' => route('storefront.demos'), 'priority' => '0.6'];
        }

        $xml = view('storefront.sitemap', ['urls' => $urls])->render();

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
