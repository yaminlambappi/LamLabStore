<section id="offers" class="scene works" data-palette="paper" data-scene="bus" data-scene-shape="-1.02 -0.82 4 10" data-scene-shape-sm="-1.02 -0.88 3 8" data-scene-tone="0.38 0.45" aria-labelledby="offers-heading">
    <div class="container-page">
        <header class="works-head">
            <h2 id="offers-heading" class="works-title">Offers<span class="accent-stop">.</span></h2>
            <p class="works-note">Prices in USD. Delivery starts when the scope, deposit, and materials are ready.</p>
            @if ($hasDemos)
                <a href="{{ route('storefront.demos') }}" class="text-link">Sample work</a>
            @endif
        </header>
        <ol class="lane-list">
            @foreach (config('offers.packages') as $slug => $package)
                <li>
                    <a href="{{ route('storefront.inquiry', ['offer' => $slug]) }}" class="lane" data-anchor="left">
                        <span class="lane-index" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="lane-name">{{ \App\Support\OfferCatalog::name($package) }}</span>
                        <span class="lane-summary">
                            <strong>{{ \App\Support\OfferCatalog::price($package) }}</strong><br>
                            {{ $package['summary'] }}<br>
                            {{ $package['delivery'] }}
                            <span class="block">Book this</span>
                        </span>
                        <span class="lane-symbol" aria-hidden="true"><x-storefront.service-symbol :category="$package['category']" /></span>
                        <span class="lane-go" aria-hidden="true">→</span>
                    </a>
                </li>
            @endforeach
        </ol>
        <ul class="flex flex-wrap gap-x-6 gap-y-3 mt-6" aria-label="Offer details">
            @foreach (config('offers.pages') as $slug => $offer)
                <li><a class="text-link" href="{{ route('storefront.offers.show', $slug) }}">{{ $offer['title'] }}</a></li>
            @endforeach
        </ul>
    </div>
</section>
