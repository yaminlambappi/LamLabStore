@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'service')

@section('content')
    <article>
        <x-storefront.page-header :title="$offer['title']" eyebrow="Offers" narrow :seo="$seo">
            <p>{{ $offer['summary'] }}</p>
        </x-storefront.page-header>

        <section class="scene service-body" data-palette="paper" data-scene="spine" data-scene-shape="-0.94 16 3 0" data-scene-tone="0.32 0" aria-labelledby="offer-brief">
            <div class="container-page service-anatomy">
                <div class="service-copy">
                    <div class="case-prose">
                        <p>{{ $offer['problem'] }}</p>
                        <h2 id="offer-brief">What you get</h2>
                    </div>
                    <ul class="cut-list">
                        @foreach ($offer['features'] as $feature)
                            <li data-anchor>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
                <aside class="service-side" data-anchor aria-labelledby="offer-pricing">
                    <h2 class="eyebrow" id="offer-pricing">Pricing in USD</h2>
                    @foreach ($packages as $key => $package)
                        <div class="service-price">
                            <h3>{{ \App\Support\OfferCatalog::name($package) }}</h3>
                            <p>{{ \App\Support\OfferCatalog::price($package) }} · {{ $package['delivery'] }}</p>
                            <a href="{{ route('storefront.inquiry', ['offer' => $key]) }}" class="transmit" aria-label="Book this offer for {{ \App\Support\OfferCatalog::name($package) }}"><span>Book this</span><i aria-hidden="true"></i></a>
                        </div>
                    @endforeach
                    <p class="service-price">Delivery starts once the scope, deposit, and required materials are ready.</p>
                    <p>{{ config('offers.revision_policy') }}</p>
                </aside>
            </div>
        </section>

        <section class="scene method" data-palette="ink" data-scene="pinch" data-scene-shape="0 120 0 0" data-scene-shape-sm="1 56 0 0" data-scene-tone="1 0.8" aria-labelledby="offer-process">
            <div class="container-page">
                <header class="method-head">
                    <p class="eyebrow">Method</p>
                    <h2 class="chapter-title" id="offer-process">How it works</h2>
                </header>
                <ol class="method-track">
                    @foreach ($offer['steps'] as $step)
                        <li>
                            <span class="method-node" data-anchor aria-hidden="true"></span>
                            <span class="mono">Stage {{ sprintf('%02d', $loop->iteration) }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        @if ($slug === 'website-chatbots')
            @include('storefront.offers.chatbot')
        @endif

        <section class="scene service-faq" data-palette="paper" data-scene="pinch" data-scene-shape="1 72 0 0" data-scene-tone="1 0.4" aria-labelledby="faq-heading">
            <div class="container-page">
                <h2 id="faq-heading" class="eyebrow">Questions</h2>
                <div class="disclosure-set service-questions">
                    @foreach ($offer['faqs'] as $faq)
                        <x-storefront.disclosure :question="$faq['q']">
                            <p>{{ $faq['a'] }}</p>
                        </x-storefront.disclosure>
                    @endforeach
                </div>
                <div class="case-prose mt-6">
                    <h2>How payment works</h2>
                    <p>{{ config('offers.payment_terms') }}</p>
                    @if ($paymentUrl)
                        <p><a class="text-link" href="{{ $paymentUrl }}">View payment instructions</a></p>
                    @else
                        <p>Payment details are sent with your written scope.</p>
                    @endif
                </div>
            </div>
        </section>
    </article>
@endsection
