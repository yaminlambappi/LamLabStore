@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'service')

@section('content')
    @php
        $form = match ($service->category?->slug) {
            'applied-ai' => 'knot',
            'backend-apis' => 'bus',
            'product-engineering' => 'ruled',
            'custom-software' => 'pinch',
            default => 'signal',
        };
        $shape = match ($form) {
            'knot' => '3 5 2.4 0.3',
            'bus' => '-1.02 -0.5 7 16',
            'ruled' => '3 1.8 0.45 1.3',
            'pinch' => '1 90 0 0',
            default => '10 0.07 1.2 0',
        };
    @endphp
    <article>
        <section class="scene room-open room-ink" data-palette="ink" data-scene="{{ $form }}" data-scene-place="0.22 0 0.58 0" data-scene-place-sm="0 0.05 0.42 0" data-scene-shape="{{ $shape }}" data-scene-tone="1 0.7" aria-labelledby="service-title">
            <i class="stage-anchor room-anchor" data-anchor aria-hidden="true"></i>
            <div class="container-page room-open-grid">
                <p class="eyebrow">{{ $service->category?->name }}</p>
                <h1 id="service-title" class="room-title is-narrow">{{ $service->name }}</h1>
                <p class="room-lead">{{ $service->summary }}</p>
                <x-storefront.plate number="01" :title="ucfirst($form).' form'" :lines="['Category '.$service->category?->slug, 'Scoped and quoted in writing']" class="room-plate" />
            </div>
            <div class="room-measure" aria-hidden="true"><x-storefront.signature :text="$service->name" /></div>
        </section>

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
