@extends('storefront.layouts.app')

@section('tone', $page->slug === 'about' ? 'ink' : 'paper')
@section('room', $page->slug === 'about' ? 'about' : 'page')

@section('content')
    @if ($preview)
        <div class="draft-banner"><div class="container-page">Draft — this page is only visible to signed-in staff.</div></div>
    @endif

    @php
        $isAbout = $page->slug === 'about';
        $isLegal = $page->footer_group === 'legal';
    @endphp

    <x-storefront.page-header
        :title="$page->title"
        :eyebrow="$isAbout ? 'Manifesto' : ($isLegal ? 'Legal' : 'Studio')"
        :scene="$isAbout ? 'ruled' : ($isLegal ? 'spine' : 'bus')"
        :palette="$isAbout ? 'ink' : 'paper'"
        :place="$isAbout ? '0.1 0 0.62 0' : '0.2 0 0.45 0'"
        :shape="$isAbout ? '3 1.9 0.42 1.42' : ($isLegal ? '0 18 4 0' : '-1.02 -0.5 6 12')"
        :tone="$isAbout ? '1 0.55' : '1 0.35'"
        :narrow="true"
        plate="01"
        :plate-lines="$isAbout ? ['Engineering philosophy', 'How LamLab thinks'] : ['Published page', $page->updated_at?->format('j F Y') ?? '']"
        :seo="$seo">
        {{ $page->summary }}
        @if ($isLegal && $page->updated_at)
            <span class="mt-3 block text-sm">Last updated {{ $page->updated_at->format('j F Y') }}</span>
        @endif
    </x-storefront.page-header>

    <section class="scene reading-room" data-palette="paper" data-scene="spine" data-scene-shape="-1.08 8 1.5 0" data-scene-tone="0.16 0" aria-label="Page body">
        <x-storefront.reading-body :markdown="$page->body">
            @if ($page->slug === 'support')
                <nav class="way-index" aria-label="Support">
                    @foreach ([
                        ['FAQ', 'Answers to common questions', route('storefront.faq')],
                        ['Services', 'What LamLab can build', route('storefront.services.index')],
                        ['Contact support', $store->support_response_time ? 'We usually reply ' . $store->support_response_time : 'Send us a message', route('storefront.contact', ['type' => 'support'])],
                    ] as $index => [$title, $body, $url])
                        <a href="{{ $url }}" data-anchor>
                            <span class="mono">{{ sprintf('%02d', $index + 1) }}</span>
                            <strong>{{ $title }}</strong>
                            <span>{{ $body }}</span>
                        </a>
                    @endforeach
                </nav>
            @endif
        </x-storefront.reading-body>
    </section>

    @if ($isAbout)
        @if (($studio->show_skills ?? true) && $skills->isNotEmpty())
            {{-- A register of the tools in active use, typeset like a specimen sheet. --}}
            <section class="scene register" data-palette="paper" data-scene="spine" data-scene-shape="-0.94 18 3 0" data-scene-shape-sm="-0.92 10 2 0" data-scene-tone="0.34 0" aria-labelledby="stack-heading">
                <span class="index-numeral" aria-hidden="true">02</span>
                <div class="container-page">
                    <header class="register-head">
                        <p class="eyebrow">Technology</p>
                        <h2 id="stack-heading" class="chapter-title">Expertise in active use</h2>
                    </header>
                    <div class="register-body">
                    <dl class="register-list">
                        @foreach ($skills as $category => $items)
                            <div>
                                <dt><span class="mono">{{ sprintf('%02d', $loop->iteration) }}</span>{{ $category }}</dt>
                                <dd>
                                    @foreach ($items as $skill)
                                        <span>{{ $skill->name }}</span>
                                    @endforeach
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                    </div>
                </div>
            </section>
        @endif

        @if ($studio?->intro)
            {{-- The threads stand up as a ruled tower behind the studio statement. --}}
            <section class="scene statement" data-palette="ink" data-scene="ruled" data-scene-place="0 0 0.62 0" data-scene-place-sm="0 0 0.44 0"
                data-scene-turn="0.25 0.2 0.05 0.06" data-scene-shape="3 1.9 0.42 1.42" aria-labelledby="statement-heading">
                <i class="stage-anchor statement-anchor" data-anchor aria-hidden="true"></i>
                <img class="stage-poster statement-poster" src="{{ asset('img/threads/ruled-ink.svg') }}" alt="" width="900" height="1200" loading="lazy" decoding="async">
                <div class="container-page statement-grid">
                    <h2 id="statement-heading" class="eyebrow">The studio</h2>
                    <p class="statement-text">{{ $studio->intro }}</p>
                    <x-storefront.plate number="02" title="Ruled tower" :lines="['Three hyperboloid sections', 'Two families of straight generators']" class="statement-plate" />
                </div>
            </section>
        @endif

        <section class="scene close" data-palette="ink" data-scene="signal" data-scene-place="0 0 1 0" data-scene-shape="11 0.08 1.4 0.86" data-scene-tone="1 0.5" aria-labelledby="about-close">
            <div class="container-page close-grid">
                <p class="eyebrow">Invitation</p>
                <h2 id="about-close" class="close-title">Start a project</h2>
                <div class="close-brief">
                    <p>Tell us what you need built. You will get a written scope and a price.</p>
                    <a href="{{ route('storefront.inquiry') }}" class="transmit transmit-light"><span>Start a project</span><i aria-hidden="true"></i></a>
                </div>
            </div>
        </section>
    @endif
@endsection
