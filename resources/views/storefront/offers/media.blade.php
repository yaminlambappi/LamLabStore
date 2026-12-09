@if (str_starts_with($offer['media_type'] ?? '', 'video/'))
    <video class="offer-media" controls playsinline preload="metadata" aria-label="{{ $offer['media_alt'] ?: $offer['title'] }}">
        <source src="{{ $offer['media_url'] }}" type="{{ $offer['media_type'] }}">
        <a href="{{ $offer['media_url'] }}">Open video</a>
    </video>
@else
    <img class="offer-media" src="{{ $offer['media_url'] }}" alt="{{ $offer['media_alt'] ?? '' }}" width="960" height="640" loading="lazy" decoding="async">
@endif
