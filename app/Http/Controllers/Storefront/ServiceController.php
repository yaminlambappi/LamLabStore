<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\Seo;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::published()->orderBy('sort_order')
            ->with(['services' => fn ($q) => $q->published()->orderBy('sort_order')])
            ->get()
            ->filter(fn ($category) => $category->services->isNotEmpty());

        $seo = Seo::make('Services', 'Custom software, web applications, APIs, and applied AI. Engagements are scoped and quoted in writing.')
            ->canonical(route('storefront.services.index'))
            ->breadcrumbs([['Home', route('storefront.home')], ['Services', route('storefront.services.index')]]);

        return view('storefront.services.index', compact('categories', 'seo'));
    }

    public function show(string $slug)
    {
        $service = Service::published()->where('slug', $slug)->with('category')->firstOrFail();

        $seo = Seo::make($service->seo_title ?: $service->name, $service->seo_description ?: $service->summary)
            ->canonical($service->url())
            ->image($service->imageUrl())
            ->breadcrumbs([
                ['Home', route('storefront.home')],
                ['Services', route('storefront.services.index')],
                [$service->name, $service->url()],
            ])
            ->schema([
                '@type' => 'Service',
                'name' => $service->name,
                'description' => $service->summary,
                'provider' => ['@type' => 'Organization', 'name' => 'LamLab', 'url' => route('storefront.home')],
                'url' => $service->url(),
                'areaServed' => ['United States', 'United Kingdom', 'Europe'],
            ]);

        if ($service->faqs) {
            $seo->schema([
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
                ], $service->faqs),
            ]);
        }

        return view('storefront.services.show', compact('service', 'seo'));
    }
}
