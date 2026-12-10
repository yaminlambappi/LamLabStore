@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'services')

@section('content')
    <x-storefront.catalog-hero eyebrow="Software & AI Studio" :title="$studioCopy['services_title']" study="phase-fold">
        {{ $studioCopy['services_lead'] }}
        <x-slot:actions>
            <a href="#capabilities" class="catalog-button">Explore services <span aria-hidden="true">↓</span></a>
            <a href="{{ route('storefront.inquiry') }}" class="catalog-link">{{ $studioCopy['services_cta'] ?? 'Book a free 20-minute call' }} ↗</a>
        </x-slot:actions>
    </x-storefront.catalog-hero>

    <section class="catalog-directory" id="capabilities" aria-labelledby="directory-heading">
        <div class="container-page">
            <h2 class="works-title" id="directory-heading">Engineering services<span class="accent-stop">.</span></h2>
            <div class="capability-grid">
                @forelse ($categories as $category)
                    <section class="capability-card" aria-labelledby="cat-{{ $category->slug }}">
                        <header class="capability-head">
                            <span class="capability-symbol" aria-hidden="true"><x-storefront.service-symbol :category="$category->slug" /></span>
                            <h3 id="cat-{{ $category->slug }}">{{ $category->name }}</h3>
                        </header>
                        <ol class="capability-list">
                            @foreach ($category->services as $service)
                                <li><a href="{{ $service->url() }}">
                                    <strong>{{ $service->name }}</strong>
                                    <span>{{ $service->summary }}</span>
                                    <i aria-hidden="true">↗</i>
                                </a></li>
                            @endforeach
                        </ol>
                    </section>
                @empty
                    <x-storefront.empty-state icon="layers" title="No services published yet">
                        <a href="{{ route('storefront.inquiry') }}" class="transmit"><span>Book a free 20-minute call</span><i aria-hidden="true"></i></a>
                    </x-storefront.empty-state>
                @endforelse
            </div>
        </div>
    </section>

    <section class="scene close" data-palette="ink" data-scene="signal" data-scene-place="0 0 1 0" data-scene-shape="11 0.08 1.4 0.86" data-scene-tone="1 0.55" aria-labelledby="services-close">
        <div class="container-page close-grid">
            <p class="eyebrow">Next</p>
            <h2 id="services-close" class="close-title">{{ $studioCopy['services_cta'] }}</h2>
            <div class="close-brief">
                <p>{{ $studioCopy['services_cta_body'] }}</p>
                <a href="{{ route('storefront.inquiry') }}" class="transmit transmit-light"><span>{{ $studioCopy['services_cta'] }}</span><i aria-hidden="true"></i></a>
            </div>
        </div>
        <i class="stage-anchor close-anchor" data-anchor aria-hidden="true"></i>
    </section>
@endsection
