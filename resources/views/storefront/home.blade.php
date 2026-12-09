@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'studio')

@section('content')
    @php
        $headline = trim($studio->hero_title ?? $store->brand_name);
        $words = preg_split('/\s+/u', $headline);
        $ending = count($words) > 3 ? implode(' ', array_splice($words, -2)) : '';
        $lines = [implode(' ', $words)];
        if (count($words) > 3) {
            $best = 1;
            $bestGap = PHP_INT_MAX;
            for ($i = 1; $i < count($words); $i++) {
                $gap = abs(mb_strlen(implode(' ', array_slice($words, 0, $i))) - mb_strlen(implode(' ', array_slice($words, $i))));
                if ($gap < $bestGap) {
                    $bestGap = $gap;
                    $best = $i;
                }
            }
            $lines = [implode(' ', array_slice($words, 0, $best)), implode(' ', array_slice($words, $best))];
        }
        $chapter = 1;
    @endphp

    {{-- 01 · Origin. The knot, woven through the headline. --}}
    <section class="scene origin" data-cycle-knot data-palette="ink" data-scene="knot" data-scene-place="-0.08 0.02 0.78 0" data-scene-place-sm="0.12 0.18 0.58 0"
        data-scene-turn="0.42 -0.62 0.18 0.05" data-scene-shape="3 5 3.2 0.38" aria-labelledby="studio-title">
        <span class="index-numeral" aria-hidden="true">01</span>
        <i class="stage-anchor origin-anchor" data-anchor aria-hidden="true"></i>
        <img class="stage-poster origin-poster" src="{{ asset('img/threads/knot-ink.svg') }}" alt="" width="1200" height="1200" decoding="async">
        <div class="origin-copy">
            <p class="eyebrow">{{ $studio->hero_eyebrow ?? 'Independent software studio' }}</p>
            <h1 id="studio-title" class="origin-title" aria-label="{{ $headline }}">
                @foreach ($lines as $line)
                    <span class="origin-line">{{ $line }}</span>
                @endforeach
                @if ($ending)<span class="origin-line"><em>{{ $ending }}</em></span>@endif
            </h1>
        </div>
        <div class="origin-foot">
            <div class="origin-brief">
                <p>{{ $studio->hero_body }} @if ($startingPrice !== null)<a href="#offers" class="text-link">Offers from ${{ number_format($startingPrice) }}</a>@endif</p>
                <div class="origin-actions">
                    <a class="transmit" href="{{ route('storefront.inquiry') }}"><span>{{ $studio->cta_label ?? 'Start a project' }}</span><i aria-hidden="true"></i></a>
                    <a class="text-link" href="#offers">See offers and prices</a>
                </div>
            </div>
        </div>
        <div class="origin-strip">
            <x-storefront.signature :text="$headline" />
            <a href="#offers" class="mono">Explore offers <span aria-hidden="true">↓</span></a>
        </div>
    </section>

    @include('storefront.partials.offer-lanes', ['number' => ++$chapter, 'carousel' => true])
    @if ($clips)
        <section class="scene exhibition" aria-labelledby="samples-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <h2 class="chapter-title" id="samples-heading">Sample work</h2>
                @include('storefront.demos.tiles', ['clips' => array_slice($clips, 0, 3)])
                <a class="text-link" href="{{ route('storefront.demos') }}">All sample work</a>
            </div>
        </section>
    @endif

    <section class="scene method" data-palette="ink" data-scene="pinch" data-scene-shape="0 120 0 0" data-scene-shape-sm="1 56 0 0" data-scene-tone="1 0.8" aria-labelledby="process-heading">
        <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
        <div class="container-page">
            <header class="method-head">
                <p class="eyebrow">Method</p>
                <h2 id="process-heading" class="chapter-title">{{ $studioCopy['method_title'] }}</h2>
            </header>
            <ol class="method-track">
                @foreach ($studio->process_steps ?? [] as $step)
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

    @php
        $availableServiceCategories = $serviceCategories->filter(fn ($category) => $category->services->isNotEmpty());
    @endphp
    @if ($availableServiceCategories->isNotEmpty())
        <section id="services" class="scene works service-catalogue" data-palette="paper" aria-labelledby="services-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <header class="works-head">
                    <h2 id="services-heading" class="works-title">Services<span class="accent-stop">.</span></h2>
                    <p class="works-note">{{ $studioCopy['services_lead'] }}</p>
                </header>
                @php
                    $serviceCount = $availableServiceCategories->sum(fn ($category) => $category->services->count());
                    $serviceIndex = -1;
                @endphp
                <div class="service-slider" data-service-slider>
                    <div class="service-slider-tabs" role="group" aria-label="Filter services by category">
                        <button class="service-slider-tab is-active" type="button" data-service-filter="all" aria-pressed="true">All services</button>
                        @foreach ($availableServiceCategories as $category)
                            <button class="service-slider-tab" type="button" data-service-filter="{{ $category->slug }}" aria-pressed="false">{{ $category->name }}</button>
                        @endforeach
                    </div>
                    <div class="service-slider-shell">
                        <button class="service-slider-control service-slider-prev" type="button" data-service-prev aria-label="Previous service">
                            <x-storefront.icon name="arrow-left" stroke="2" />
                        </button>
                        <div class="service-slider-track" data-service-track>
                    @foreach ($availableServiceCategories as $category)
                        @foreach ($category->services as $service)
                            @php($serviceIndex++)
                            <article class="service-panel{{ $serviceIndex === intdiv($serviceCount - 1, 2) ? ' is-active' : '' }}" data-service-panel data-category="{{ $category->slug }}">
                                @if ($image = $service->imageUrl())
                                    <img class="service-panel-image" src="{{ $image }}" alt="" width="960" height="540" loading="lazy" decoding="async">
                                @else
                                    <div class="service-panel-art"><x-storefront.service-symbol :category="$category->slug" /></div>
                                @endif
                                <div class="service-panel-shade">
                                    <span class="service-panel-count">{{ $category->services->count() }} {{ \Illuminate\Support\Str::plural('service', $category->services->count()) }}</span>
                                    <div class="service-panel-copy">
                                        <p class="eyebrow">{{ $category->name }}</p>
                                        <h3>{{ $service->name }}</h3>
                                        <p class="service-panel-summary">{{ $service->summary }}</p>
                                        <a class="service-panel-link" href="{{ $service->url() }}">Explore service <span aria-hidden="true">↗</span></a>
                                    </div>
                                    <a class="service-panel-arrow" href="{{ $service->url() }}" aria-label="Explore {{ $service->name }}">
                                        <x-storefront.icon name="arrow-up-right" stroke="2" />
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    @endforeach
                        </div>
                        <button class="service-slider-control service-slider-next" type="button" data-service-next aria-label="Next service">
                            <x-storefront.icon name="arrow-right" stroke="2" />
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($studio && count($studio->why_items ?? []))
        {{-- A vertical cable cinched at each reason. --}}
        <section class="scene reasons" data-palette="paper" data-scene="pinch" data-scene-shape="1 56 0 0" data-scene-shape-sm="1 36 0 0" data-scene-tone="0.4 0.35" aria-labelledby="why-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <header class="reasons-head">
                    <p class="eyebrow">Reasons</p>
                    <h2 id="why-heading" class="chapter-title">{{ $studioCopy['why_title'] }}</h2>
                </header>
                <ol class="reason-list">
                    @foreach (array_slice($studio->why_items, 0, 4) as $item)
                        <li>
                            <span class="reason-node" data-anchor aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if ($bookingQuestions->isNotEmpty())
        <section class="scene service-faq" aria-labelledby="buyer-faq">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                @include('storefront.partials.buyer-faq')
                <a class="text-link" href="{{ route('storefront.faq') }}">All questions</a>
            </div>
        </section>
    @endif

    {{-- The bundle resolves into a single signal: the invitation. --}}
    <section class="scene close" data-palette="ink" data-scene="signal" data-scene-place="0 0 1 0" data-scene-shape="12 0.09 1.6 0.86" data-scene-shape-sm="10 0.06 1 0.86" data-scene-tone="1 0.6" aria-labelledby="close-heading">
        <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
        <div class="container-page close-grid">
            <p class="eyebrow">Invitation</p>
            <h2 id="close-heading" class="close-title">{{ $studio->cta_title ?? 'Start a project' }}</h2>
            <div class="close-brief">
                @if ($studio->cta_body ?? null)<p>{{ $studio->cta_body }}</p>@endif
                <a href="{{ route('storefront.inquiry') }}" class="transmit transmit-light"><span>{{ $studio->cta_label ?? 'Start a project' }}</span><i aria-hidden="true"></i></a>
            </div>
        </div>
        <i class="stage-anchor close-anchor" data-anchor aria-hidden="true"></i>
    </section>
@endsection
