@props(['title', 'eyebrow', 'lead', 'project' => false])
<section class="correspondence-room" data-palette="ink" data-scene="{{ $project ? 'knot' : 'signal' }}"
    @if ($project) data-cycle-knot @else data-scene-converge="#studio-message" @endif data-scene-place="0 0 {{ $project ? '0.46' : '0.64' }} 0" data-scene-place-sm="0 0 0.22 0" data-scene-tone-sm="0.45 0.22"
    data-scene-shape="{{ $project ? '3 5 3.2 0.38' : '14 0.09 1.4 0' }}" data-scene-tone="0.76 0.55" aria-labelledby="correspondence-title">
    <div class="container-page correspondence-grid">
        <header class="correspondence-intro">
            <div class="correspondence-copy">
                <p class="eyebrow">{{ $eyebrow }}</p>
                <h1 id="correspondence-title">{{ $title }}</h1>
                <p class="correspondence-lead">{{ $lead }}</p>
            </div>
            <div class="correspondence-study" aria-hidden="true">
                <i class="stage-anchor" data-anchor></i>
                <img class="stage-poster" src="{{ asset('img/threads/'.($project ? 'knot' : 'ruled').'-ink.svg') }}" alt="" width="900" height="900">
                <x-storefront.signature :text="$title" />
            </div>
            @unless ($project && session('status'))
                <a class="write-slide" href="#name" data-write-slide>
                    <span class="write-slide-thumb" aria-hidden="true">→</span>
                    <span>{{ $project ? 'Begin your brief' : 'Write a message' }}</span>
                </a>
            @endunless
        </header>
        <div class="correspondence-sheet">{{ $slot }}</div>
        @isset($aside)<div class="correspondence-resources">{{ $aside }}</div>@endisset
    </div>
</section>
