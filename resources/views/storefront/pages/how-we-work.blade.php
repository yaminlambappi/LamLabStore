@extends('storefront.layouts.app')

@section('tone', 'paper')
@section('room', 'page')

@section('content')
    <x-storefront.page-header
        :title="$page->title"
        eyebrow="Software & AI Studio"
        scene="bus"
        palette="paper"
        place="0.2 0 0.45 0"
        shape="-1.02 -0.5 6 12"
        tone="1 0.35"
        :narrow="true"
        plate="01">
        {{ $page->summary }}
    </x-storefront.page-header>

    <section class="scene reading-room" data-palette="paper" aria-label="How we work">
        <x-storefront.reading-body :markdown="$page->body" />
    </section>

    @if ($studio && count($studio->process_steps ?? []))
        <section class="scene method" data-palette="ink" aria-labelledby="process-heading">
            <div class="container-page">
                <h2 id="process-heading" class="chapter-title">{{ $studioCopy['method_title'] }}</h2>
                <ol class="method-track">
                    @foreach ($studio->process_steps as $step)
                        <li>
                            <span class="mono">Stage {{ sprintf('%02d', $loop->iteration) }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['body'] }}</p>
                            @if (! empty($step['timeframe']))<p class="mono">{{ $step['timeframe'] }}</p>@endif
                        </li>
                    @endforeach
                </ol>
                <a class="transmit" href="{{ route('storefront.inquiry', ['from' => url('/how-we-work')]) }}"><span>{{ $studio->cta_label ?: 'Book a free 20-minute call' }}</span><i aria-hidden="true"></i></a>
            </div>
        </section>
    @endif
@endsection
