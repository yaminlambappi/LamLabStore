<?php

use App\Models\StudioOffer;
use Database\Seeders\LamLabCatalogSeeder;

beforeEach(function () {
    seedPublishedStorefront();
    $this->seed(LamLabCatalogSeeder::class);
});

it('shows the saved setup, monthly coverage, demo and booking target together', function () {
    $offer = StudioOffer::where('slug', 'website-ai-sales-assistant')->sole();
    $package = $offer->tiers()->sole();
    $package->update(['price' => 499, 'monthly' => 59, 'delivery' => 'About 3–5 days']);

    $this->get('/offers/' . $offer->slug)->assertOk()
        ->assertSeeTextInOrder(['Pricing', '$499', '$59/month', 'About 3–5 days', 'What’s included',
            $offer->features[0], 'Monthly coverage', $package->monthly_details, 'Sample conversation',
            $offer->chat_examples[0]['a'], 'Stage 01', 'Outside this offer', 'Payment details',
            'A 50% deposit starts the work.', $offer->faqs[0]['q'], $offer->campaign_cta_label, 'Start an inquiry'])
        ->assertSee(route('storefront.inquiry', ['offer' => $package->booking_key]), false)
        ->assertDontSeeText('single-issue rescue sprint')
        ->assertDontSeeText('The deliverables listed above');
});

it('shows the rescue payment exception and both booking options without chat or recurring fees', function () {
    $this->get('/offers/broken-site-rescue')->assertOk()
        ->assertSeeText('you pay after you see the fix working')
        ->assertDontSeeText('Monthly coverage')
        ->assertDontSeeText('Sample conversation')
        ->assertSeeInOrder(['id="offer-next"', 'offer=mkt-fix-single', 'offer=mkt-fix-sprint'], false);
});

it('lets an editor replace and remove chat examples and explain recurring charges', function () {
    $offer = StudioOffer::where('slug', 'website-ai-sales-assistant')->sole();
    $data = $offer->only(['slug', 'title', 'summary', 'audience', 'exclusions', 'steps', 'faqs', 'demo_category', 'artwork', 'sort_order', 'is_published']) + [
        'features' => implode("\n", $offer->features),
        'tiers' => $offer->tiers->toArray(),
        'outcome' => 'Answers ready for launch',
        'chat_examples_present' => 1,
        'chat_examples' => [['q' => 'Can we schedule a meeting?', 'a' => 'Which day works best?']],
    ];
    $data['steps'][0]['timeframe'] = 'First morning';
    $data['tiers'][0]['monthly_details'] = 'Includes ongoing monitoring.';
    $this->actingAs(superAdmin())->put(route('offers.update', $offer), $data)->assertSessionHasNoErrors();
    $this->get('/offers/' . $offer->slug)->assertOk()->assertSeeText('First morning')
        ->assertSeeText('Answers ready for launch')->assertSeeText('Which day works best?')
        ->assertSeeText('Includes ongoing monitoring.');

    unset($data['chat_examples']);
    $data['tiers'][0]['monthly'] = null;
    $this->put(route('offers.update', $offer), $data)->assertSessionHasNoErrors();
    $this->get('/offers/' . $offer->slug)->assertOk()
        ->assertDontSeeText('Sample conversation')->assertDontSeeText('Includes ongoing monitoring.');
});
