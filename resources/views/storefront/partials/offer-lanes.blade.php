<section id="offers" class="scene works offer-gallery" data-palette="paper" aria-labelledby="offers-heading">
    @isset($number)<span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', $number) }}</span>@endisset
    <div class="container-page">
        <header class="works-head">
            <h2 id="offers-heading" class="works-title">Offers<span class="accent-stop">.</span></h2>
            <p class="works-note">{{ $studioCopy['offers_lead'] }}</p>
        </header>
        <div class="offer-grid">
            @forelse (\App\Support\OfferCatalog::pages() as $pageSlug => $offer)
                <article class="offer-object">
                    <div class="offer-frame" data-format="{{ $offer['demo_category'] }}" data-orientation="{{ $offer['orientation'] }}">@include('storefront.offers.media')</div>
                    <div class="offer-caption">
                        <p class="eyebrow">{{ $offer['demo_category'] }}</p>
                        <h3><a href="{{ route('storefront.offers.show', $pageSlug) }}">{{ $offer['title'] }}</a></h3>
                        <p>{{ $offer['summary'] }}</p>
                        @foreach ($offer['tiers'] as $key => $tier)
                            <div class="offer-ticket">
                                <div><strong>{{ \App\Support\OfferCatalog::name($tier) }}</strong>
                                    <span>{{ \App\Support\OfferCatalog::price($tier) }} · {{ $tier['delivery'] }}</span></div>
                                <a class="text-link" href="{{ route('storefront.inquiry', ['offer' => $key]) }}" aria-label="Book this: {{ \App\Support\OfferCatalog::name($tier) }}">Book this</a>
                            </div>
                        @endforeach
                        <a class="text-link" href="{{ route('storefront.offers.show', $pageSlug) }}">Explore offer →</a>
                    </div>
                </article>
            @empty
                <a class="transmit" href="{{ route('storefront.inquiry') }}">Discuss a custom project</a>
            @endforelse
        </div>
    </div>
</section>
