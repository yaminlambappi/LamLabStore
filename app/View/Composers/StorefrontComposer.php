<?php

namespace App\View\Composers;

use App\Models\Page;
use App\Models\Post;
use App\Models\StudioSetting;
use App\Settings\GeneralSettings;
use App\Settings\IntegrationSettings;
use App\Settings\SeoSettings;
use App\Support\DemoGallery;
use Illuminate\Support\Facades\Cache;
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
            'studioCopy' => StudioSetting::publicCopy(),
            'navCategories' => [],
            'navHasPosts' => config('storefront_launch.insights_enabled') && $nav['has_posts'],
            'navHasDemos' => DemoGallery::clips() !== [],
            'footerPages' => $pages['groups'],
            'publishedPages' => $pages['slugs'],
            'logoUrl' => $store->logo_path ? route('storefront.mark', hash('sha256', $store->logo_path)) : asset('img/logo.svg'),
        ];
    }
}
