<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Markdown;
use App\Support\Seo;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        $preview = ! $page->is_published;
        abort_if($preview && ! auth('web')->check(), 404);

        $seo = Seo::make($page->meta_title ?: $page->title, $page->meta_description ?: ($page->summary ?: Markdown::plain($page->body)))
            ->canonical($page->url())
            ->noindex($preview)
            ->breadcrumbs([['Home', route('storefront.home')], [$page->title, $page->url()]]);

        $studio = $slug === 'about' ? \App\Models\StudioSetting::query()->first() : null;
        $skills = $slug === 'about' && ($studio->show_skills ?? true)
            ? \App\Models\PortfolioSkill::visible()->get()->groupBy('category')
            : collect();

        return view($slug === 'about' ? 'storefront.pages.about' : 'storefront.pages.show', compact('page', 'seo', 'preview', 'studio', 'skills'));
    }
}
