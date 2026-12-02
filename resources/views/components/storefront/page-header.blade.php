@props([
    'title',
    'eyebrow' => null,
    'seo' => null,
    'narrow' => false,
    'scene' => 'ruled',
    'place' => '0.18 0 0.55 0',
    'placeSm' => '0 0.1 0.42 0',
    'turn' => '0.2 0.35 0.1 0.05',
    'shape' => '3 1.7 0.4 1.35',
    'tone' => '1 0.55',
    'palette' => 'ink',
    'plate' => null,
    'plateLines' => [],
])
@php
    $words = preg_split('/\s+/u', trim($title));
    $lines = [$title];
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
@endphp
<section {{ $attributes->class(['scene', 'room-open', "room-{$palette}"]) }}
    data-palette="{{ $palette }}"
    data-scene="{{ $scene }}"
    data-scene-place="{{ $place }}"
    data-scene-place-sm="{{ $placeSm }}"
    data-scene-turn="{{ $turn }}"
    data-scene-shape="{{ $shape }}"
    data-scene-tone="{{ $tone }}"
    aria-labelledby="room-title">
    <i class="stage-anchor room-anchor" data-anchor aria-hidden="true"></i>
    @if ($palette === 'ink')
        <img class="stage-poster room-poster" src="{{ asset('img/threads/ruled-ink.svg') }}" alt="" width="900" height="1200" decoding="async">
    @else
        <img class="stage-poster room-poster" src="{{ asset('img/threads/ruled-paper.svg') }}" alt="" width="900" height="1200" decoding="async">
    @endif
    <div class="container-page room-open-grid">
        @if ($seo)
            @include('storefront.partials.breadcrumbs', ['seo' => $seo])
        @endif
        @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h1 id="room-title" class="room-title {{ $narrow ? 'is-narrow' : '' }}">
            @foreach ($lines as $line)
                <span>{{ $line }}</span>
            @endforeach
        </h1>
        @if ($slot->isNotEmpty())
            <div class="room-lead">{{ $slot }}</div>
        @endif
        @isset($actions)
            <div class="room-actions">{{ $actions }}</div>
        @endisset
        @if ($plate)
            <x-storefront.plate :number="$plate" :title="$title" :lines="$plateLines" class="room-plate" />
        @endif
    </div>
    <div class="room-measure" aria-hidden="true">
        <x-storefront.signature :text="$title" />
    </div>
</section>
