<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\StudioSetting;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::published()->orderBy('sort_order')
            ->with(['services' => fn ($q) => $q->published()->orderBy('sort_order')])
            ->get()
            ->filter(fn ($category) => $category->services->isNotEmpty());

        $copy = StudioSetting::publicCopy();
        $seo = Seo::make($copy['services_seo_title'] ?? 'Services', $copy['services_seo_description'] ?? 'AI chat agents, automations, and custom software from LamLab.')
            ->canonical(route('storefront.services.index'))
            ->breadcrumbs([['Home', route('storefront.home')], ['Services', route('storefront.services.index')]]);

        return view('storefront.services.index', compact('categories', 'seo'));
    }

    public function show(string $slug): RedirectResponse|View
    {
        $service = Service::query()->where('slug', $slug)->with('category')->first();
        if ($service?->redirect_to) {
            return redirect($service->redirect_to, 301);
        }
        abort_unless($service?->is_published, 404);

        $schema = [
            '@type' => 'Service',
            'name' => $service->name,
            'description' => $service->summary,
            'provider' => ['@type' => 'Organization', 'name' => 'LamLab', 'url' => route('storefront.home')],
            'url' => $service->url(),
            'areaServed' => ['United States', 'United Kingdom', 'Europe'],
        ];
        if ($service->is_price_public && $service->starting_price) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => $service->starting_price,
                'priceCurrency' => $service->currency ?: 'USD',
            ];
        }

        $seo = Seo::make($service->seo_title ?: $service->name, $service->seo_description ?: $service->summary)
            ->canonical($service->url())
            ->image($service->imageUrl())
            ->breadcrumbs([
                ['Home', route('storefront.home')],
                ['Services', route('storefront.services.index')],
                [$service->name, $service->url()],
            ])
            ->schema($schema);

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

        $foundingSpots = (int) StudioSetting::query()->value('founding_spots_remaining');

        return view('storefront.services.show', compact('service', 'seo', 'foundingSpots'));
    }
}
