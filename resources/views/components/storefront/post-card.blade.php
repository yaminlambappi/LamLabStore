@props(['post', 'headingLevel' => 'h2'])
@php($cover = $post->coverUrl())
<article {{ $attributes->class('surface card-hover group relative flex flex-col p-3') }}>
    <div class="media-frame aspect-[16/9]">
        @if ($cover)
            <img src="{{ $cover }}" alt="" loading="lazy" decoding="async" width="960" height="540" class="h-full w-full object-cover transition-transform duration-500 ease-soft group-hover:scale-[1.03]">
        @else
            <div class="flex h-full w-full items-center justify-center text-brand-700/40" aria-hidden="true"><x-storefront.icon name="book" class="h-10 w-10" stroke="1.25" /></div>
        @endif
    </div>
    <div class="flex flex-1 flex-col px-2 pb-1.5 pt-4">
        <p class="caption">
            @if ($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j M Y') }}</time> · @endif{{ $post->readingMinutes() }} min read
        </p>
        <{{ $headingLevel }} class="mt-1.5 text-[17px] font-semibold leading-snug tracking-tight text-ink">
            <a href="{{ $post->url() }}" class="after:absolute after:inset-0 after:rounded-card focus:outline-none">{{ $post->title }}</a>
        </{{ $headingLevel }}>
        @if ($post->excerpt)
            <p class="mt-2 line-clamp-3 text-sm leading-6 text-muted">{{ $post->excerpt }}</p>
        @endif
        <span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-semibold text-brand-700" aria-hidden="true">
            Read article <x-storefront.icon name="arrow-right" class="h-4 w-4 transition-transform duration-300 ease-soft group-hover:translate-x-0.5" />
        </span>
    </div>
</article>
