@php
    $offers = \App\Support\OfferCatalog::pages();
    if ($catalog ?? false) {
        $offers = collect($offers)->sortBy(fn ($offer) => $offer['demo_category'] === 'Promo video' ? 1 : 0)->all();
    }
    $carousel = ($carousel ?? false) && count($offers) > 1;
    $offerCategories = collect($offers)->pluck('demo_category')->unique()->values();
    $initialOfferSlug = array_key_exists('starter-stack', $offers) ? 'starter-stack' : array_key_first($offers);
    $foundingSpots = $foundingSpots ?? (int) \App\Models\StudioSetting::query()->value('founding_spots_remaining');
@endphp
<section id="offers" class="scene works offer-gallery" data-palette="paper" aria-labelledby="offers-heading">
    @isset($number)<span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', $number) }}</span>@endisset
    <div class="container-page">
        <header class="works-head">
            <h2 id="offers-heading" class="works-title">{{ ($catalog ?? false) ? 'Explore packages' : 'Offers' }}<span class="accent-stop">.</span></h2>
            <p class="works-note">{{ $studioCopy['offers_lead'] }}</p>
            @if (($foundingSpots ?? 0) > 0)
                <p class="mono">{{ $foundingSpots }} founding {{ \Illuminate\Support\Str::plural('spot', $foundingSpots) }} left</p>
            @endif
        </header>
        @if ($carousel)
            <div class="offer-carousel" data-offer-carousel data-gallery aria-labelledby="offers-heading" role="region" aria-roledescription="carousel">
                <div class="service-slider-tabs offer-carousel-tabs" role="group" aria-label="Filter offers by category">
                    <button class="service-slider-tab is-active" type="button" data-gallery-filter data-offer-filter="all" aria-pressed="true">All offers</button>
                    @foreach ($offerCategories as $category)
                        <button class="service-slider-tab" type="button" data-gallery-filter data-offer-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>
        @endif
        <div class="{{ $carousel ? 'offer-carousel-track' : 'offer-grid' }}" @if ($carousel) data-offer-track data-gallery-track @endif>
            @forelse ($offers as $pageSlug => $offer)
                <article class="offer-object{{ $carousel ? ' offer-slide' : '' }}{{ $carousel && $pageSlug === $initialOfferSlug ? ' is-active' : '' }}" @if ($carousel) data-offer-slide data-gallery-slide data-category="{{ $offer['demo_category'] }}" @endif>
                    <div class="offer-frame" data-format="{{ $offer['demo_category'] }}" data-orientation="{{ $offer['orientation'] }}">@include('storefront.offers.media')</div>
                    <div class="offer-caption">
                        <div class="offer-copy">
                            <p class="eyebrow offer-category"><span class="offer-category-dots" aria-hidden="true"><i></i><i></i></span>{{ $offer['demo_category'] }}</p>
                            <h3><a href="{{ route('storefront.offers.show', $pageSlug) }}">{{ $offer['title'] }}</a></h3>
                            <p>{{ $offer['summary'] }}</p>
                            @if ($pageSlug === 'founding-client' && $foundingSpots > 0)
                                <p class="mono">{{ $foundingSpots }} founding {{ \Illuminate\Support\Str::plural('spot', $foundingSpots) }} left</p>
                            @endif
                        </div>
                        <div class="offer-packages">
                            @foreach ($offer['tiers'] as $key => $tier)
                                <div class="offer-ticket">
                                    <span class="offer-ticket-symbol" aria-hidden="true">
                                        <x-storefront.service-symbol :category="match ($offer['demo_category']) {
                                            'Chatbot', 'Promo video', 'Bundle', 'Call', 'Founding' => 'ai-agents',
                                            'Web', 'Media' => 'media',
                                            'Rescue' => 'rescue',
                                            default => 'software',
                                        }" />
                                    </span>
                                    <span class="offer-ticket-divider" aria-hidden="true"></span>
                                    <div class="offer-ticket-copy">
                                        <strong>{{ \App\Support\OfferCatalog::name($tier) }}</strong>
                                        <span>{{ \App\Support\OfferCatalog::price($tier) }} – {{ $tier['delivery'] }}</span>
                                    </div>
                                    <a class="offer-ticket-booking" href="{{ route('storefront.inquiry', ['offer' => $key]) }}" aria-label="Book this: {{ \App\Support\OfferCatalog::name($tier) }}">Book this</a>
                                </div>
                            @endforeach
                        </div>
                        <a class="text-link offer-explore" href="{{ route('storefront.offers.show', $pageSlug) }}">Explore offer <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            @empty
                <a class="transmit" href="{{ route('storefront.inquiry') }}">Discuss a custom project</a>
            @endforelse
        </div>
        @if ($carousel)
                @include('storefront.partials.gallery-controls', ['item' => 'offer'])
            </div>
        @endif
    </div>
</section>
