@php
    $offers = \App\Support\OfferCatalog::pages();
    $carousel = ($carousel ?? false) && count($offers) > 1;
    $offerCategories = collect($offers)->pluck('demo_category')->unique()->values();
    $initialOfferSlug = array_key_exists('landing-pages', $offers) ? 'landing-pages' : array_key_first($offers);
@endphp
<section id="offers" class="scene works offer-gallery" data-palette="paper" aria-labelledby="offers-heading">
    @isset($number)<span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', $number) }}</span>@endisset
    <div class="container-page">
        <header class="works-head">
            <h2 id="offers-heading" class="works-title">Offers<span class="accent-stop">.</span></h2>
            <p class="works-note">{{ $studioCopy['offers_lead'] }}</p>
        </header>
        @if ($carousel)
            <div class="offer-carousel" data-offer-carousel>
                <div class="service-slider-tabs offer-carousel-tabs" role="group" aria-label="Filter offers by category">
                    <button class="service-slider-tab is-active" type="button" data-offer-filter="all" aria-pressed="true">All offers</button>
                    @foreach ($offerCategories as $category)
                        <button class="service-slider-tab" type="button" data-offer-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>
                <div class="offer-carousel-shell">
                <button class="offer-carousel-control offer-carousel-prev" type="button" data-offer-prev aria-label="Previous offer">
                    <x-storefront.icon name="arrow-left" stroke="2" />
                </button>
        @endif
        <div class="{{ $carousel ? 'offer-carousel-track' : 'offer-grid' }}" @if ($carousel) data-offer-track @endif>
            @forelse ($offers as $pageSlug => $offer)
                <article class="offer-object{{ $carousel ? ' offer-slide' : '' }}{{ $carousel && $pageSlug === $initialOfferSlug ? ' is-active' : '' }}" @if ($carousel) data-offer-slide data-category="{{ $offer['demo_category'] }}" @endif>
                    <div class="offer-frame" data-format="{{ $offer['demo_category'] }}" data-orientation="{{ $offer['orientation'] }}">@include('storefront.offers.media')</div>
                    <div class="offer-caption">
                        <div class="offer-copy">
                            <p class="eyebrow offer-category"><span class="offer-category-dots" aria-hidden="true"><i></i><i></i></span>{{ $offer['demo_category'] }}</p>
                            <h3><a href="{{ route('storefront.offers.show', $pageSlug) }}">{{ $offer['title'] }}</a></h3>
                            <p>{{ $offer['summary'] }}</p>
                        </div>
                        <div class="offer-packages">
                            @foreach ($offer['tiers'] as $key => $tier)
                                <div class="offer-ticket">
                                    <span class="offer-ticket-symbol" aria-hidden="true">
                                        <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">
                                            <path d="M5 11h22v17H5zM5 11l3-7h22l-3 7M12 4l-3 7m10-7-3 7m10-7-3 7" />
                                            <path d="m14 16 6 3.5-6 3.5z" />
                                        </svg>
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
                <button class="offer-carousel-control offer-carousel-next" type="button" data-offer-next aria-label="Next offer">
                    <x-storefront.icon name="arrow-right" stroke="2" />
                </button>
                </div>
            </div>
        @endif
    </div>
</section>
