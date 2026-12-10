@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'service')

@section('content')
    <article>
        <x-storefront.catalog-hero :eyebrow="$service->category?->name ?? 'Software engineering'" :title="$service->name" study="standing-wave">
            {{ $service->summary }}
            <x-slot:actions>
                <a class="catalog-button" href="{{ route('storefront.inquiry', ['service' => $service->id]) }}">Discuss this service ↗</a>
                <a class="catalog-link" href="{{ route('storefront.services.index') }}">All services</a>
            </x-slot:actions>
        </x-storefront.catalog-hero>

        <section class="scene service-body" data-palette="paper" data-scene="spine" data-scene-shape="-0.94 16 3 0" data-scene-tone="0.32 0" aria-label="Service brief">
            <div class="container-page service-anatomy">
                <div class="service-copy">
                    <div class="case-prose whitespace-pre-line">{{ $service->body }}</div>
                    @if ($service->features)
                        <ul class="cut-list">
                            @foreach ($service->features as $feature)
                                <li data-anchor>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <aside class="service-side" data-anchor>
                    <p class="eyebrow">Pricing</p>
                    <p class="service-price">{{ $service->pricing_note }}</p>
                    <a href="{{ route('storefront.inquiry', ['service' => $service->id]) }}" class="transmit"><span>Discuss this service</span><i aria-hidden="true"></i></a>
                </aside>
            </div>
        </section>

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
    </article>
@endsection
