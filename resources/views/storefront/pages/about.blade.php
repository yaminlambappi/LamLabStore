@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'about')

@section('content')
    @if ($preview)
        <div class="draft-banner"><div class="container-page">Draft — this page is only visible to signed-in staff.</div></div>
    @endif
    @php
        $reading = \App\Support\Markdown::indexed($page->body);
        $hasStudio = filled($studio?->intro) || filled($page->body);
        $hasSkills = $skills->isNotEmpty();
    @endphp

    <header class="scene about-cover" data-palette="ink" data-scene="knot" data-cycle-knot
        data-scene-place="0.42 0 0.65 0" data-scene-place-sm="0 0 0.40 0"
        data-scene-turn="0.42 -0.62 0.18 0.05" data-scene-shape="3 5 3.2 0.38" data-scene-tone="0.86 0">
        <div class="container-page about-cover-grid">
            <div class="about-cover-copy">
                <p class="eyebrow">Manifesto</p>
                <h1>{{ $page->title }}</h1>
                @if ($page->summary)<p class="about-deck">{{ $page->summary }}</p>@endif
            </div>
            <div class="about-specimen" aria-hidden="true">
                <i class="stage-anchor" data-anchor></i>
                <img class="stage-poster" src="{{ asset('img/threads/knot-ink.svg') }}" alt="" width="1200" height="1200">
                <x-storefront.signature :text="$page->title" />
            </div>
            <nav class="about-contents" aria-label="On this page">
                @if ($hasStudio)<a href="#studio"><span>The studio</span> <i aria-hidden="true">↓</i></a>@endif
                @if ($hasSkills)<a href="#stack-heading"><span>Expertise</span> <i aria-hidden="true">↓</i></a>@endif
                <a href="#about-close"><span>Book a call</span> <i aria-hidden="true">↓</i></a>
            </nav>
        </div>
    </header>

    @if ($hasStudio)
        <section class="scene about-story" data-palette="paper" data-scene="spine" data-scene-shape="-0.94 16 3 0" data-scene-tone="0.32 0" aria-labelledby="studio">
            <div class="container-page about-story-grid">
                <header class="about-studio-note">
                    <h2 id="studio">The studio</h2>
                    @if ($studio?->intro)<p>{{ $studio->intro }}</p>@endif
                    @if (count($reading['headings']) > 1)
                        <nav aria-label="Studio chapters">
                            @foreach ($reading['headings'] as $id => $label)
                                <a href="#{{ $id }}">{{ $label }}</a>
                            @endforeach
                        </nav>
                    @endif
                </header>
                <div class="prose-lamlab about-manuscript" data-reading-body>{{ $reading['html'] }}</div>
            </div>
        </section>
    @endif

    @if ($hasSkills)
        <section class="scene about-expertise" data-palette="ink" data-scene="ruled" data-scene-place="0.62 0 0.51 0" data-scene-place-sm="0.62 0 0.30 0" data-scene-tone="0.50 0" aria-labelledby="stack-heading">
            <div class="container-page">
                <p class="eyebrow">Technology</p>
                <h2 id="stack-heading">Expertise in active use</h2>
                <dl class="about-skills">
                    @foreach ($skills as $category => $items)
                        <div class="about-skill">
                            <dt><span class="mono" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>{{ $category }}</dt>
                            <dd><ul>
                                @foreach ($items as $skill)<li>{{ $skill->name }}</li>@endforeach
                            </ul></dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>
    @endif

    <section class="scene about-inquiry" data-palette="ink" data-scene="signal" data-scene-shape="12 0.09 1.5 0.86" data-scene-tone="0.72 0.5" aria-labelledby="about-close">
        <div class="container-page">
            <h2 id="about-close">Book a free 20-minute call</h2>
            <div>
                <p>Tell us what is stuck. You will get a written scope and a price if the work is a fit.</p>
                <a href="{{ route('storefront.inquiry') }}" class="transmit"><span>Book a free 20-minute call</span><i aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
@endsection
