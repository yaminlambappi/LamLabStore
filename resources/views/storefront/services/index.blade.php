@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'services')

@section('content')
    <section class="scene room-open room-ink" data-palette="ink" data-scene="bus" data-scene-shape="-1.02 -0.7 5 12" data-scene-shape-sm="-1.02 -0.82 4 8" data-scene-tone="0.7 0.55" aria-labelledby="services-title">
        <span class="index-numeral" aria-hidden="true">01</span>
        <div class="container-page room-open-grid">
            <p class="eyebrow">Services</p>
            <h1 id="services-title" class="room-title">
                <span>Software</span>
                <span>development for</span>
                <span>international clients<span class="accent-stop">.</span></span>
            </h1>
            <p class="room-lead">Custom software, web applications, APIs, and applied AI. Every engagement is scoped and quoted in writing.</p>
            <x-storefront.plate number="01" title="Service bus" :lines="['One lane per capability', 'Hover a lane to isolate it']" class="room-plate" />
        </div>
        <div class="room-measure" aria-hidden="true"><x-storefront.signature text="services" /></div>
    </section>

    <section class="scene works architecture-room" data-palette="paper" data-scene="bus" data-scene-shape="-1.02 -0.82 4 10" data-scene-shape-sm="-1.02 -0.88 3 8" data-scene-tone="0.38 0.45" aria-label="Service catalogue">
        <div class="container-page">
            @php($lane = 0)
            @forelse ($categories as $category)
                <section class="category-band" aria-labelledby="cat-{{ $category->slug }}">
                    <header class="category-band-head">
                        <p class="eyebrow">Category {{ sprintf('%02d', $loop->iteration) }}</p>
                        <h2 id="cat-{{ $category->slug }}" class="category-title">{{ $category->name }}</h2>
                        <i class="stage-anchor" data-anchor aria-hidden="true"></i>
                    </header>
                    <ol class="lane-list">
                        @foreach ($category->services as $service)
                            <li>@include('storefront.partials.service-row', ['index' => ++$lane, 'categorySlug' => $category->slug])</li>
                        @endforeach
                    </ol>
                </section>
            @empty
                <x-storefront.empty-state icon="layers" title="No services published yet">
                    <a href="{{ route('storefront.inquiry') }}" class="transmit"><span>Start a project</span><i aria-hidden="true"></i></a>
                </x-storefront.empty-state>
            @endforelse
        </div>
    </section>

    <section class="scene close" data-palette="ink" data-scene="signal" data-scene-place="0 0 1 0" data-scene-shape="11 0.08 1.4 0.86" data-scene-tone="1 0.55" aria-labelledby="services-close">
        <div class="container-page close-grid">
            <p class="eyebrow">Next</p>
            <h2 id="services-close" class="close-title">Describe the work</h2>
            <div class="close-brief">
                <p>If a service fits, LamLab replies with a written scope and a price.</p>
                <a href="{{ route('storefront.inquiry') }}" class="transmit transmit-light"><span>Start a project</span><i aria-hidden="true"></i></a>
            </div>
        </div>
        <i class="stage-anchor close-anchor" data-anchor aria-hidden="true"></i>
    </section>
@endsection
