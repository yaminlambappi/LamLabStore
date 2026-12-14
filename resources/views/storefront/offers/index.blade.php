@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'offers')

@section('content')
    <section class="scene specimen-hero" data-palette="ink" aria-labelledby="offers-title">
        @if (filled($studioCopy['studio_film_poster']))
            <div class="specimen-hero-media" aria-hidden="true">
                <img src="{{ url($studioCopy['studio_film_poster']) }}" alt="" width="1200" height="502" fetchpriority="high">
            </div>
        @endif
        <div class="reference-collection-inner specimen-intro">
            <div>
                <p class="eyebrow">{{ $studioCopy['studio_eyebrow'] }}</p>
                <h1 id="offers-title">{{ $studioCopy['offers_heading'] }}</h1>
            </div>
            <div>
                @if (filled($studioCopy['offers_intro']))<p>{{ $studioCopy['offers_intro'] }}</p>@endif
                <div class="catalog-actions">
                    @if ($offerCatalog->isNotEmpty())
                        <a class="catalog-button" href="#offers">Explore packages <span aria-hidden="true">↓</span></a>
                    @endif
                    @if ($hasPublishedServices)<a class="catalog-link" href="{{ route('storefront.services.index') }}">Custom services <span aria-hidden="true">↗</span></a>@endif
                </div>
            </div>
        </div>
    </section>

    @if ($offerCatalog->isNotEmpty())
        <section id="offers" class="scene offer-directory" data-palette="ink" aria-labelledby="offers-heading">
            <div class="reference-collection-inner">
                <header class="collection-head">
                    <h2 id="offers-heading">{{ Str::before($studioCopy['offers_gallery_title'], ' ') }} @if(str_contains($studioCopy['offers_gallery_title'], ' '))<em>{{ Str::after($studioCopy['offers_gallery_title'], ' ') }}</em>@endif</h2>
                    <p>{{ $studioCopy['offers_lead'] }} <a class="text-link" href="#compare-packages">{{ $studioCopy['offers_compare_title'] }} <span aria-hidden="true">↓</span></a></p>
                </header>
                <x-storefront.specimen-frames />
                <ul class="offer-specimens">
                    @foreach ($offerCatalog as $slug => $offer)
                        <li>
                            <a class="reference-specimen" href="{{ route('storefront.offers.show', $slug) }}">
                                <x-storefront.specimen-media :offer="$offer" />
                                <span class="specimen-caption"><span>{{ $offer['title'] }}</span> <small>{{ $offer['demo_category'] }}</small></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="scene offer-comparison" id="compare-packages" data-palette="ink" aria-labelledby="offer-comparison-heading">
            <div class="reference-collection-inner">
                <h2 class="works-title" id="offer-comparison-heading">{{ $studioCopy['offers_compare_title'] }}<span class="accent-stop">.</span></h2>
                @foreach ($offerCatalog as $slug => $offer)
                    <article class="compare-offer" aria-labelledby="offer-{{ $slug }}">
                        <header>
                            <h3 id="offer-{{ $slug }}"><a href="{{ route('storefront.offers.show', $slug) }}">{{ $offer['title'] }} <span aria-hidden="true">↗</span></a></h3>
                            <p>{{ $offer['summary'] }}</p>
                            @if ($slug === 'founding-client' && $foundingSpots > 0)
                                <p class="offer-availability">{{ $foundingSpots }} founding {{ \Illuminate\Support\Str::plural('spot', $foundingSpots) }} left</p>
                            @endif
                        </header>
                        <ul>
                            @foreach ($offer['tiers'] as $key => $tier)
                                @php($name = \App\Support\OfferCatalog::name($tier))
                                <li class="compare-offer-tier">
                                    <span><strong>{{ $name }}</strong><span>{{ $tier['delivery'] }}</span></span>
                                    <span class="compare-price">{{ \App\Support\OfferCatalog::price($tier) }}</span>
                                    <a class="offer-tier-action" href="{{ route('storefront.inquiry', ['offer' => $key]) }}" aria-label="Book {{ $name }}">Book <span aria-hidden="true">↗</span></a>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </section>
    @else
        <div class="container-page offer-directory">
            <a class="catalog-button" href="{{ route('storefront.inquiry') }}">{{ $studioCopy['offers_empty_cta'] }} <span aria-hidden="true">↗</span></a>
        </div>
    @endif
@endsection
