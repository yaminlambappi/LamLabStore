@props(['eyebrow', 'title', 'study' => 'harmonic-knot'])
<section class="catalog-hero" aria-labelledby="catalog-title" data-palette="ink">
    <div class="container-page catalog-hero-grid">
        <div class="catalog-intro">
            <p class="catalog-label">{{ $eyebrow }}</p>
            <h1 id="catalog-title">{{ $title }}</h1>
            <div class="catalog-lead">{{ $slot }}</div>
            <div class="catalog-actions">{{ $actions }}</div>
        </div>
        <div class="catalog-specimen">
            @isset($media)
                {{ $media }}
            @else
                <img class="catalog-sculpture" src="{{ asset('img/studies/'.$study.'.webp') }}"
                    srcset="{{ asset('img/studies/'.$study.'-480.webp') }} 480w, {{ asset('img/studies/'.$study.'-640.webp') }} 640w, {{ asset('img/studies/'.$study.'.webp') }} 1120w"
                    sizes="(max-width: 720px) 90vw, 42vw" alt="" fetchpriority="high">
            @endisset
        </div>
    </div>
</section>
