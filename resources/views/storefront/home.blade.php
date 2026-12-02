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
    <section class="scene origin" data-palette="ink" data-scene="knot" data-scene-place="-0.08 0.02 0.78 0" data-scene-place-sm="0.12 0.18 0.58 0"
        data-scene-turn="0.42 -0.62 0.18 0.05" data-scene-shape="3 5 3.2 0.38" data-scene-front="0.22" data-scene-front-sm="off" aria-labelledby="studio-title">
        <i class="stage-anchor origin-anchor" data-anchor aria-hidden="true"></i>
        <img class="stage-poster origin-poster" src="{{ asset('img/threads/knot-ink.svg') }}" alt="" width="1200" height="1200" decoding="async">
        <x-storefront.plate number="01" title="Knot T(3,5)" :lines="['64 threads, 3 twists', 'p = 3, q = 5']" class="origin-plate" />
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
                <p>{{ $studio->hero_body ?? $store->tagline }}</p>
                <div class="origin-actions">
                    <a class="transmit" href="{{ route('storefront.inquiry') }}"><span>{{ $studio->cta_label ?? 'Start a project' }}</span><i aria-hidden="true"></i></a>
                    <a class="text-link" href="{{ route('storefront.portfolio') }}">Engineer portfolio</a>
                </div>
            </div>
            <div class="origin-states" role="group" aria-label="Knot states" data-stage-controls hidden>
                <span class="mono">State</span>
                <button type="button" data-stage-state="woven" data-stage-label="Woven" aria-pressed="true"><i>01</i> Woven</button>
                <button type="button" data-stage-state="exposed" data-stage-label="Exposed" aria-pressed="false"><i>02</i> Exposed</button>
                <button type="button" data-stage-state="dissolved" data-stage-label="Dissolving" aria-pressed="false"><i>03</i> Dissolving</button>
            </div>
        </div>
        <div class="origin-strip">
            <x-storefront.signature :text="$headline" />
            <a href="#studio-index" class="mono">Explore the studio <span aria-hidden="true">↓</span></a>
        </div>
    </section>
    <div id="studio-index" tabindex="-1"></div>

    @if (($studio->show_services ?? true) && $services->isNotEmpty())
        {{-- 02 · The knot unravels into a bus; each lane terminates in a service. --}}
        <section class="scene works" data-palette="paper" data-scene="bus" data-scene-shape="-1.02 -0.82 4 10" data-scene-shape-sm="-1.02 -0.88 3 8" data-scene-tone="0.38 0.45" aria-labelledby="services-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <header class="works-head">
                    <p class="eyebrow">Services</p>
                    <h2 id="services-heading" class="works-title">What we build<span class="accent-stop">.</span></h2>
                    <p class="works-note">Each lane is one service. Hover a line to trace it.</p>
                    <a href="{{ route('storefront.services.index') }}" class="text-link">All services</a>
                </header>
                <ol class="lane-list">
                    @foreach ($services as $service)
                        <li>@include('storefront.partials.service-row', ['index' => $loop->iteration])</li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if (($studio->show_projects ?? true) && $portfolioProjects->isNotEmpty())
        <section class="scene exhibition" data-palette="ink" data-scene="spine" data-scene-shape="0.94 22 5 0" aria-labelledby="work-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <p class="eyebrow">Selected work</p>
                <h2 id="work-heading" class="chapter-title">Featured projects</h2>
                <div class="exhibit-list">
                    @foreach ($portfolioProjects as $project)
                        @include('storefront.partials.project-exhibit')
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($studio->show_skills ?? true) && $skills->isNotEmpty())
        {{-- A register of the tools in active use, typeset like a specimen sheet. --}}
        <section class="scene register" data-palette="paper" data-scene="spine" data-scene-shape="-0.94 18 3 0" data-scene-shape-sm="-0.92 10 2 0" data-scene-tone="0.34 0" aria-labelledby="stack-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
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

    @if ($studio && count($studio->why_items ?? []))
        {{-- A vertical cable cinched at each reason. --}}
        <section class="scene reasons" data-palette="paper" data-scene="pinch" data-scene-shape="1 56 0 0" data-scene-shape-sm="1 36 0 0" data-scene-tone="0.4 0.35" aria-labelledby="why-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <header class="reasons-head">
                    <p class="eyebrow">Reasons</p>
                    <h2 id="why-heading" class="chapter-title">Why work with {{ $store->brand_name }}</h2>
                </header>
                <ol class="reason-list">
                    @foreach ($studio->why_items as $item)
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

    @if ($studio && count($studio->process_steps ?? []))
        {{-- The same cable runs sideways through each stage of an engagement. --}}
        <section class="scene method" data-palette="ink" data-scene="pinch" data-scene-shape="0 120 0 0" data-scene-shape-sm="1 56 0 0" data-scene-tone="1 0.8" aria-labelledby="process-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <header class="method-head">
                    <p class="eyebrow">Method</p>
                    <h2 id="process-heading" class="chapter-title">How an engagement runs</h2>
                </header>
                <ol class="method-track">
                    @foreach ($studio->process_steps as $step)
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
    @endif

    @if (($studio->show_founder ?? true) && $profile)
        <section class="scene founder" data-palette="paper" data-scene="spine" data-scene-shape="0.92 22 4 0" data-scene-shape-sm="0.9 12 3 0" data-scene-tone="0.45 0" aria-labelledby="founder-heading">
            <div class="container-page founder-grid">
                <figure class="founder-plate" data-resolve>
                    <i class="stage-anchor founder-anchor" data-anchor aria-hidden="true"></i>
                    @if ($profile->photoUrl())
                        <img src="{{ $profile->photoUrl() }}" alt="Portrait of {{ $profile->name }}" width="640" height="800" loading="lazy">
                    @else
                        <canvas class="founder-field" data-contour="{{ $profile->name }}" aria-hidden="true"></canvas>
                    @endif
                    <x-storefront.quadtree :seed="$profile->name" />
                    <i class="crop crop-tl" aria-hidden="true"></i><i class="crop crop-br" aria-hidden="true"></i>
                    <figcaption><span>Portrait</span><span>The engineer</span></figcaption>
                </figure>
                <div class="founder-copy">
                    <p class="eyebrow">The engineer</p>
                    <h2 id="founder-heading" class="founder-name">{{ $profile->name }}</h2>
                    @if ($profile->title)<p class="founder-role">{{ $profile->title }}</p>@endif
                    <p class="founder-intro">{{ $profile->introduction }}</p>
                    <a href="{{ route('storefront.portfolio') }}" class="text-link">Open the portfolio</a>
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="scene correspondence" data-palette="paper" data-scene="spine" data-scene-shape="0.94 22 4 0" aria-labelledby="notes-heading">
            <div class="container-page">
                <p class="eyebrow">Correspondence</p>
                <h2 id="notes-heading" class="chapter-title">From published notes</h2>
                <div class="proof-list">
                    @foreach ($testimonials as $testimonial)
                        <blockquote class="proof">
                            <p>{{ $testimonial->quote }}</p>
                            <footer>
                                <span>{{ $testimonial->name }}</span>
                                @if ($testimonial->role)<span>{{ $testimonial->role }}</span>@endif
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($studio->show_insights ?? true) && $posts->isNotEmpty())
        <section class="scene journal-home" data-palette="paper" data-scene="signal" data-scene-place="0 0 1 0" data-scene-shape="9 0.05 1.4 0" data-scene-shape-sm="7 0.04 0.9 0" data-scene-tone="0.7 0" aria-labelledby="insights-heading">
            <span class="index-numeral" aria-hidden="true">{{ sprintf('%02d', ++$chapter) }}</span>
            <div class="container-page">
                <header class="journal-home-head">
                    <p class="eyebrow">Journal</p>
                    <h2 id="insights-heading" class="chapter-title">Latest writing</h2>
                    <i class="stage-anchor journal-anchor" data-anchor aria-hidden="true"></i>
                    <a class="text-link" href="{{ route('storefront.blog.index') }}">Journal index</a>
                </header>
                <div class="journal-index">
                    @foreach ($posts as $post)
                        <x-storefront.post-card :post="$post" heading-level="h3" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- The bundle resolves into a single signal: the invitation. --}}
    <section class="scene close" data-palette="ink" data-scene="signal" data-scene-place="0 0 1 0" data-scene-shape="12 0.09 1.6 0.86" data-scene-shape-sm="10 0.06 1 0.86" data-scene-tone="1 0.6" aria-labelledby="close-heading">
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
