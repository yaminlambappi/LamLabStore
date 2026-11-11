<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Support\Markdown;
use App\Support\Seo;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::published()->ordered()->get();
        $groups = collect(Faq::GROUPS)->map(fn ($label, $key) => ['label' => $label, 'items' => $faqs->where('group', $key)->values()])
            ->filter(fn ($group) => $group['items']->isNotEmpty());

        $seo = Seo::make('Frequently asked questions', 'Answers to common questions about buying, downloading, licensing and supporting LamLab products.')
            ->canonical(route('storefront.faq'))
            ->breadcrumbs([['Home', route('storefront.home')], ['FAQ', route('storefront.faq')]]);

        if ($faqs->isNotEmpty()) {
            $seo->schema([
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn (Faq $faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => Markdown::plain($faq->answer, 1000)],
                ])->all(),
            ]);
        }

        return view('storefront.faq', compact('groups', 'seo'));
    }
}
