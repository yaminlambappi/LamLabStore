@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'service')

@section('content')
    @php
        $booking = $service->cta_url
            ? url($service->cta_url)
            : route('storefront.inquiry', ['service' => $service->slug, 'from' => url()->current()]);
        $cta = $service->cta_label ?: 'Book a free 20-minute call';
    @endphp
    <article>
        <x-storefront.catalog-hero :eyebrow="$service->category?->name ?? 'Software & AI Studio'" :title="$service->name" study="standing-wave">
            {{ $service->tagline ?: $service->summary }}
            <x-slot:actions>
                <a class="catalog-button" href="{{ $booking }}">{{ $cta }} ↗</a>
                <a class="catalog-link" href="{{ route('storefront.services.index') }}">All services</a>
            </x-slot:actions>
        </x-storefront.catalog-hero>

        <section class="scene service-body" data-palette="paper" data-scene="spine" data-scene-shape="-0.94 16 3 0" data-scene-tone="0.32 0" aria-label="Service brief">
            <div class="container-page service-anatomy">
                <div class="service-copy">
                    @if ($service->problem)
                        <h2 class="chapter-title">The problem</h2>
                        <p>{{ $service->problem }}</p>
                        @if ($service->stakes)<p>{{ $service->stakes }}</p>@endif
                        @if ($service->outcome)
                            <h2 class="chapter-title">What you get</h2>
                            <p>{{ $service->outcome }}</p>
                        @endif
                    @else
                        <div class="case-prose whitespace-pre-line">{{ $service->body }}</div>
                    @endif
                    @if ($service->deliverables ?: $service->features)
                        <ul class="cut-list">
                            @foreach ($service->deliverables ?: $service->features as $feature)
                                <li data-anchor>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($service->who_its_for)
                        <h2 class="eyebrow">Who it’s for</h2>
                        <p>{{ $service->who_its_for }}</p>
                    @endif
                </div>
                <aside class="service-side" data-anchor>
                    <p class="eyebrow">Pricing</p>
                    <p class="service-price">{{ $service->price_note ?: $service->pricing_note }}</p>
                    @if ($service->timeline)<p>{{ $service->timeline }}</p>@endif
                    <a href="{{ $booking }}" class="transmit"><span>{{ $cta }}</span><i aria-hidden="true"></i></a>
                    @if ($service->demo_url)
                        <a class="text-link" href="{{ $service->demo_url }}">Live demo</a>
                    @endif
                </aside>
            </div>
        </section>

        @if ($service->process_steps)
            <section class="scene method" data-palette="ink" aria-labelledby="service-plan">
                <div class="container-page">
                    <h2 id="service-plan" class="chapter-title">Talk, build, launch</h2>
                    <ol class="method-track">
                        @foreach ($service->process_steps as $step)
                            <li>
                                <span class="mono">Stage {{ sprintf('%02d', $loop->iteration) }}</span>
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['body'] }}</p>
                                @if (! empty($step['timeframe']))<p class="mono">{{ $step['timeframe'] }}</p>@endif
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @endif

        @if ($service->slug === 'ai-chat-agent')
            @include('storefront.offers.chatbot')
        @endif

        @if ($foundingSpots > 0)
            <section class="scene service-body" aria-labelledby="founding-heading">
                <div class="container-page">
                    <h2 id="founding-heading" class="chapter-title">Founding clients</h2>
                    <p>{{ $foundingSpots }} founding {{ \Illuminate\Support\Str::plural('spot', $foundingSpots) }} left. The discount is for permission to publish an honest case study after delivery. We do not invent quotes.</p>
                    <a class="text-link" href="{{ route('storefront.offers.show', 'founding-client') }}">See the founding client offer</a>
                </div>
            </section>
        @endif

        @if ($service->faqs)
            <section class="scene service-faq" data-palette="paper" data-scene="pinch" data-scene-shape="1 72 0 0" data-scene-tone="1 0.4" aria-labelledby="faq-heading">
                <div class="container-page">
                    <h2 id="faq-heading" class="eyebrow">Questions</h2>
                    <div class="disclosure-set service-questions">
                        @foreach ($service->faqs as $faq)
                            <x-storefront.disclosure :question="$faq['q']">
                                <p>{{ $faq['a'] }}</p>
                            </x-storefront.disclosure>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <div class="offer-booking">
            <span>{{ $service->price_note ?: $cta }}</span>
            <a href="{{ $booking }}" class="transmit"><span>{{ $cta }}</span><i aria-hidden="true"></i></a>
        </div>
    </article>
@endsection
