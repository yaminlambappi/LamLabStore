@props(['title', 'eyebrow' => null, 'seo' => null, 'narrow' => false])
<section {{ $attributes->class('border-b border-line/80') }}>
    <div @class(['container-page pb-10 pt-8 sm:pb-14 sm:pt-10', 'max-w-3xl' => $narrow])>
        @if ($seo)
            @include('storefront.partials.breadcrumbs', ['seo' => $seo])
        @endif
        @if ($eyebrow)
            <p class="eyebrow mt-8">{{ $eyebrow }}</p>
        @endif
        <h1 @class(['display text-4xl leading-[1.1] sm:text-5xl', 'mt-3' => $eyebrow, 'mt-8' => ! $eyebrow])>{{ $title }}</h1>
        @if ($slot->isNotEmpty())
            <div class="lead mt-4 max-w-2xl">{{ $slot }}</div>
        @endif
        @isset($actions)
            <div class="mt-7">{{ $actions }}</div>
        @endisset
    </div>
</section>
