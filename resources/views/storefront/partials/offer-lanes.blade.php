<section id="offers" class="scene works" data-palette="paper" data-scene="bus" data-scene-shape="-1.02 -0.82 4 10" data-scene-shape-sm="-1.02 -0.88 3 8" data-scene-tone="0.38 0.45" aria-labelledby="offers-heading">
    @isset($number)<span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', $number) }}</span>@endisset
    <div class="container-page">
        <header class="works-head">
            <h2 id="offers-heading" class="works-title">Offers<span class="accent-stop">.</span></h2>
            <p class="works-note">Prices in USD. Delivery starts when the scope, deposit, and materials are ready.</p>
        </header>
        @php($row = 0)
        <ol class="lane-list">
            @foreach (config('offers.pages') as $pageSlug => $offer)
                @foreach ($offer['packages'] as $key)
                    @php($package = config('offers.packages')[$key])
                    <li class="lane" data-anchor="left">
                        <span class="lane-index">{{ sprintf('%02d', ++$row) }}</span>
                        <a class="lane-name" href="{{ route('storefront.offers.show', $pageSlug) }}">{{ \App\Support\OfferCatalog::name($package) }}</a>
                        <span class="lane-summary"><strong>{{ \App\Support\OfferCatalog::price($package) }}</strong><br>{{ $package['summary'] }}<br>{{ $package['delivery'] }}</span>
                        <a class="text-link" aria-label="Book this: {{ \App\Support\OfferCatalog::name($package) }}" href="{{ route('storefront.inquiry', ['offer' => $key]) }}">Book this</a>
                    </li>
                @endforeach
            @endforeach
        </ol>
    </div>
</section>
