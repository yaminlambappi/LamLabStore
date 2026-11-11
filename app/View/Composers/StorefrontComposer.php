<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Settings\GeneralSettings;
use App\Settings\IntegrationSettings;
use App\Settings\SeoSettings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Shared data for every storefront view (brand, navigation, footer).
 */
class StorefrontComposer
{
    private ?array $shared = null;

    public function compose(View $view): void
    {
        $view->with($this->shared ??= $this->build());
    }

    private function build(): array
    {
        $store = app(GeneralSettings::class);

        $nav = Cache::remember('storefront:nav', now()->addHour(), fn () => [
            'categories' => Category::active()->whereNull('parent_id')->ordered()
                ->whereHas('products', Product::publishedConstraint())
                ->limit(8)->get(['id', 'name', 'slug'])->map(fn ($c) => ['name' => $c->name, 'url' => $c->url()])->all(),
            'has_posts' => Post::published()->exists(),
        ]);

        $pages = Cache::remember('storefront:footer', now()->addHour(), function () {
            $published = Page::published()->orderBy('sort_order')->get(['title', 'slug', 'footer_group']);

            return [
                'slugs' => $published->pluck('slug')->all(),
                'groups' => $published->whereNotNull('footer_group')
                    ->groupBy('footer_group')
                    ->map(fn ($group) => $group->map(fn ($page) => ['title' => $page->title, 'url' => $page->url()])->values()->all())
                    ->all(),
            ];
        });

        return [
            'store' => $store,
            'seoDefaults' => app(SeoSettings::class),
            'integrations' => app(IntegrationSettings::class),
            'navCategories' => $nav['categories'],
            'navHasPosts' => $nav['has_posts'],
            'footerPages' => $pages['groups'],
            'publishedPages' => $pages['slugs'],
            'logoUrl' => $store->logo_path ? Storage::disk('public')->url($store->logo_path) : asset('img/logo.svg'),
        ];
    }
}
