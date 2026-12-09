<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use App\Models\PortfolioSkill;
use App\Models\Post;
use App\Models\Service;
use App\Models\StudioSetting;
use App\Models\Testimonial;
use App\Settings\GeneralSettings;
use App\Settings\HomepageSettings;
use App\Settings\SeoSettings;
use App\Support\DemoGallery;
use App\Support\Seo;

class HomeController extends Controller
{
    public function index(HomepageSettings $homepage, SeoSettings $seoSettings, GeneralSettings $store)
    {
        $studio = StudioSetting::query()->first();
        $profile = PortfolioProfile::query()->where('is_published', true)->first();
        $services = ($studio?->show_services ?? true)
            ? Service::published()->with('category:id,slug')->orderBy('sort_order')->limit(6)->get()
            : collect();
        $portfolioProjects = ($studio?->show_projects ?? true)
            ? PortfolioProject::published()->where('is_featured', true)->orderBy('sort_order')->limit(3)->get()
            : collect();
        $skills = ($studio?->show_skills ?? true)
            ? PortfolioSkill::visible()->get()->groupBy('category')
            : collect();
        $posts = config('storefront_launch.insights_enabled') && ($studio?->show_insights ?? true)
            ? Post::published()->latest('published_at')->limit(3)->get()
            : collect();
        $hasDemos = DemoGallery::clips() !== [];
        $testimonials = $homepage->show_testimonials
            ? Testimonial::published()->with('product:id,name,slug')->orderBy('sort_order')->limit(6)->get()
            : collect();

        $seo = Seo::make($studio?->seo_title, $studio?->seo_description ?: $seoSettings->default_description)
            ->canonical(route('storefront.home'))
            ->schema(array_filter([
                '@type' => 'Organization',
                'name' => $store->brand_name,
                'description' => $studio?->intro,
                'url' => route('storefront.home'),
                'logo' => asset('img/logo.svg'),
                'email' => $profile?->email,
                'sameAs' => array_values(array_filter(array_merge(
                    array_values($store->social_links ?: []),
                    array_column($profile->social_links ?? [], 'url'),
                ))) ?: null,
            ]))
            ->schema([
                '@type' => 'WebSite',
                'name' => $store->brand_name,
                'url' => route('storefront.home'),
            ]);

        if (! ($studio?->show_testimonials ?? true)) {
            $testimonials = collect();
        }

        return view('storefront.home', compact(
            'homepage', 'studio', 'profile', 'services', 'portfolioProjects', 'skills', 'posts', 'testimonials', 'hasDemos', 'seo',
        ));
    }
}
