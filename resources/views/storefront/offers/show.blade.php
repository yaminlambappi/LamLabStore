@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'service')

@section('content')
    @php
        $firstKey = array_key_first($packages);
        $first = $packages[$firstKey];
        $booking = route('storefront.inquiry', ['offer' => $firstKey]);
    @endphp
    <article class="offer-detail" data-track-view="view_item" data-track-type="offer" data-track-id="{{ $slug }}" data-track-label="{{ $offer['title'] }}">
        <x-storefront.catalog-hero class="offer-detail-hero" :eyebrow="$offer['demo_category'].' / Studio offer'" :title="$offer['title']">
            <p>{{ $offer['summary'] }}</p>
            <p class="catalog-price"><strong>@if (count($packages) > 1)From @endif{{ \App\Support\OfferCatalog::price($first) }}</strong> · {{ $first['delivery'] }}</p>
            <x-slot:actions>
                <a href="{{ $booking }}" class="catalog-button">Book this ↗</a>
                <a href="#pricing" class="catalog-link">{{ count($packages) > 1 ? 'Compare tiers' : 'Pricing details' }} ↓</a>
            </x-slot:actions>
            <x-slot:media><figure class="offer-frame" data-orientation="{{ $offer['orientation'] }}">@include('storefront.offers.media')</figure></x-slot:media>
        </x-storefront.catalog-hero>

        <x-storefront.catalog-gallery :items="array_slice($offer['media_items'], 1)" />

        <section class="scene service-body" aria-labelledby="deliverables">
            <div class="container-page service-anatomy">
                <div>
                    <h2 id="deliverables" class="chapter-title">What you get</h2>
                    <ul class="cut-list">
                        @foreach ($offer['features'] as $feature)<li>{{ $feature }}</li>@endforeach
                    </ul>
                </div>
                <aside class="service-side">
                    <h2 class="eyebrow">Who it’s for</h2>
                    <p>{{ $offer['audience'] }}</p>
                </aside>
            </div>
        </section>

        <section class="scene method" data-palette="ink" aria-labelledby="offer-process">
            <div class="container-page">
                <h2 class="chapter-title" id="offer-process">How it works</h2>
                <ol class="method-track">
                    @foreach ($offer['steps'] as $step)
                        <li>
                            <span class="lane-symbol"><x-storefront.service-symbol :category="['custom-software', 'backend-apis', 'full-stack-web', 'product-engineering'][$loop->index % 4]" /></span>
                            <span class="mono">Stage {{ sprintf('%02d', $loop->iteration) }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['body'] }}</p>
                            @if (! empty($step['timeframe']))<p class="mono">{{ $step['timeframe'] }}</p>@endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="scene service-body" aria-labelledby="offer-preview">
            <div class="container-page">
                <h2 class="chapter-title" id="offer-preview">Sample work</h2>
                @if ($clips)
                    @include('storefront.demos.tiles')
                @else
                    <div class="desk-plate">
                        <h3>{{ $offer['demo_category'] === 'Promo video' ? 'Free 10-second sample on request' : 'Free 10-second workflow walkthrough on request' }}</h3>
                        <p>{{ $offer['demo_category'] === 'Promo video' ? 'Send your concept and references for a short preview.' : 'Request a short walkthrough of your proposed workflow.' }}</p>
                        <a class="text-link" href="{{ route('storefront.inquiry', ['offer' => $firstKey, 'sample' => 1]) }}">Request a sample</a>
                    </div>
                @endif
            </div>
        </section>
        @if ($slug === 'founding-client')
            @php($spots = (int) \App\Models\StudioSetting::query()->value('founding_spots_remaining'))
            @if ($spots > 0)
                <section class="scene service-body" aria-labelledby="founding-count">
                    <div class="container-page">
                        <h2 id="founding-count" class="chapter-title">{{ $spots }} founding {{ \Illuminate\Support\Str::plural('spot', $spots) }} left</h2>
                        <p>{{ $studioCopy['founding_case_study'] }}</p>
                    </div>
                </section>
            @endif
        @endif

        <section class="scene service-body" id="pricing" aria-labelledby="pricing-title">
            <div class="container-page">
                <h2 class="chapter-title" id="pricing-title">Pricing in USD</h2>
                <table class="offer-prices">
                    <thead><tr><th scope="col">Package</th><th scope="col">Price</th><th scope="col">Delivery</th></tr></thead>
                    <tbody>
                        @foreach ($packages as $key => $package)
                            <tr>
                                <th scope="row">{{ \App\Support\OfferCatalog::name($package) }}<br><a href="{{ route('storefront.inquiry', ['offer' => $key]) }}" class="text-link">Book this</a></th>
                                <td>{{ \App\Support\OfferCatalog::price($package) }}</td>
                                <td>{{ $package['delivery'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="case-prose">
                    <h3>What’s included</h3><p>{{ $studioCopy['offer_scope_note'] }}</p>
                    <h3>Outside this offer</h3><p>{{ $offer['exclusions'] }}</p>
                    <h3>Revisions, payment and delivery</h3>
                    <p>{{ $studioCopy['revision_policy'] }} {{ $studioCopy['payment_terms'] }}</p>
                    <p>{{ $studioCopy['offer_delivery_note'] }}</p>
                    @if ($paymentUrl)
                        <a class="text-link" href="{{ $paymentUrl }}">View payment instructions</a>
                    @else
                        <p>{{ $studioCopy['offer_payment_note'] }}</p>
                    @endif
                </div>
            </div>
        </section>
        <section class="scene service-faq" aria-labelledby="faq-heading">
            <div class="container-page">
                <h2 id="faq-heading" class="chapter-title">Questions</h2>
                <div class="disclosure-set service-questions">
                    @foreach ($offer['faqs'] as $faq)
                        <x-storefront.disclosure :question="$faq['q']"><p>{{ $faq['a'] }}</p></x-storefront.disclosure>
                    @endforeach
                </div>
            </div>
        </section>
        <div class="offer-booking">
            <span>{{ \App\Support\OfferCatalog::price($first) }}</span>
            <a href="{{ $booking }}" class="transmit"><span>Book this</span><i aria-hidden="true"></i></a>
        </div>
    </article>
@endsection
