<?php

use App\Models\OfferTier;
use App\Models\Service;
use App\Models\StudioOffer;
use App\Support\OfferCatalog;
use Database\Seeders\LamLabCatalogSeeder;
use Illuminate\Support\Facades\Artisan;

beforeEach(function () {
    seedEmptyStorefront();
});

it('seeds nine published services and five linked featured offers idempotently', function () {
    Artisan::call('db:seed', ['--class' => LamLabCatalogSeeder::class, '--no-interaction' => true]);

    $serviceSlugs = [
        'ai-chat-agent',
        'ai-automation',
        'ai-promo-video',
        'web-applications',
        'bug-fix-rescue',
        'ecommerce-development',
        'business-website-design',
        'business-process-automation',
        'cloud-deployment-devops',
    ];
    $offerSlugs = [
        'website-ai-sales-assistant',
        'ai-powered-workforce',
        'brand-promo-spotlight',
        'build-your-idea',
        'broken-site-rescue',
    ];

    expect(Service::query()->count())->toBe(9)
        ->and(Service::query()->whereIn('slug', $serviceSlugs)->where('is_published', true)->count())->toBe(9)
        ->and(StudioOffer::query()->count())->toBe(5)
        ->and(StudioOffer::query()->whereIn('slug', $offerSlugs)->where('is_published', true)->count())->toBe(5);

    foreach ($serviceSlugs as $slug) {
        $service = Service::query()->where('slug', $slug)->firstOrFail();
        expect($service->summary)->not->toBeEmpty()
            ->and($service->seo_title)->not->toBeEmpty()
            ->and($service->cta_url)->toContain($slug)
            ->and($service->managed_by)->toBe(LamLabCatalogSeeder::MANAGED);
    }

    $links = [
        'website-ai-sales-assistant' => 'ai-chat-agent',
        'ai-powered-workforce' => 'ai-automation',
        'brand-promo-spotlight' => 'ai-promo-video',
        'build-your-idea' => 'web-applications',
        'broken-site-rescue' => 'bug-fix-rescue',
    ];
    foreach ($links as $offerSlug => $serviceSlug) {
        $offer = StudioOffer::query()->where('slug', $offerSlug)->with(['service', 'tiers'])->firstOrFail();
        expect($offer->service?->slug)->toBe($serviceSlug)
            ->and($offer->email_subject)->not->toBeEmpty()
            ->and($offer->campaign_cta_label)->not->toBeEmpty()
            ->and($offer->campaign_utm)->toContain('utm_campaign=')
            ->and($offer->tiers)->not->toBeEmpty();
    }

    expect(OfferTier::query()->where('booking_key', 'mkt-ai-chat-setup')->value('price'))->toBe(299)
        ->and(OfferTier::query()->where('booking_key', 'mkt-promo-15')->value('price'))->toBe(149);

    $before = Service::query()->count();
    $offersBefore = StudioOffer::query()->count();
    Artisan::call('db:seed', ['--class' => LamLabCatalogSeeder::class, '--no-interaction' => true]);
    expect(Service::query()->count())->toBe($before)
        ->and(StudioOffer::query()->count())->toBe($offersBefore)
        ->and(Service::query()->whereIn('slug', $serviceSlugs)->pluck('slug')->unique()->count())->toBe(9)
        ->and(StudioOffer::query()->whereIn('slug', $offerSlugs)->pluck('slug')->unique()->count())->toBe(5);
});

it('preserves administrator-managed catalog rows', function () {
    Artisan::call('db:seed', ['--class' => LamLabCatalogSeeder::class, '--no-interaction' => true]);

    $service = Service::query()->where('slug', 'ai-chat-agent')->firstOrFail();
    $service->update([
        'name' => 'Admin Locked Chat Agent',
        'managed_by' => 'admin',
        'content_hash' => 'admin-lock',
    ]);

    Artisan::call('db:seed', ['--class' => LamLabCatalogSeeder::class, '--no-interaction' => true]);

    expect($service->fresh()->name)->toBe('Admin Locked Chat Agent')
        ->and($service->fresh()->managed_by)->toBe('admin');
});

it('replaces previous launch services and offers with the fresh catalog only', function () {
    seedPublishedStorefront();
    expect(Service::query()->where('slug', 'business-management-system')->exists())->toBeTrue()
        ->and(StudioOffer::query()->where('slug', 'starter-stack')->exists())->toBeTrue();

    Artisan::call('db:seed', ['--class' => LamLabCatalogSeeder::class, '--no-interaction' => true]);

    expect(Service::query()->count())->toBe(9)
        ->and(StudioOffer::query()->count())->toBe(5)
        ->and(Service::query()->where('slug', 'business-management-system')->exists())->toBeFalse()
        ->and(Service::query()->where('slug', 'custom-software-development')->exists())->toBeFalse()
        ->and(StudioOffer::query()->whereIn('slug', ['founding-client', 'starter-stack', 'fix-it-fast', 'discovery-call'])->count())->toBe(0)
        ->and(OfferCatalog::pages())->toHaveKey('website-ai-sales-assistant')
        ->and(OfferCatalog::pages())->not->toHaveKey('starter-stack');

    $this->get(route('storefront.services.show', 'ecommerce-development'))
        ->assertOk()
        ->assertSee('E-commerce Development')
        ->assertSee('Request an ecommerce quote');

    $this->get(route('storefront.offers.show', 'broken-site-rescue'))
        ->assertOk()
        ->assertSee('Is Your Website or Application Broken?')
        ->assertSee('Single-Issue Rescue')
        ->assertSee('Book this');

    expect(StudioOffer::query()->where('slug', 'broken-site-rescue')->value('campaign_cta_label'))
        ->toBe('Request Technical Assistance');

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee(route('storefront.services.show', 'cloud-deployment-devops'), false)
        ->assertSee(route('storefront.offers.show', 'build-your-idea'), false)
        ->assertDontSee(route('storefront.offers.show', 'starter-stack'), false);
});
