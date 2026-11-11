@props(['product', 'headingLevel' => 'h3'])
@php
    $cover = $product->getFirstMedia('cover');
    $image = $cover ? ($cover->hasGeneratedConversion('card') ? $cover->getUrl('card') : $cover->getUrl()) : null;
    $category = $product->relationLoaded('categories') ? $product->categories->first() : null;
@endphp
<article {{ $attributes->class('group relative flex flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white transition-shadow duration-200 hover:shadow-lg hover:shadow-zinc-200/60') }}>
    <div class="relative aspect-[4/3] overflow-hidden border-b border-zinc-100 bg-zinc-100">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $product->name }} preview" loading="lazy" decoding="async" width="960" height="720" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-zinc-50 to-zinc-100">
                <span class="text-5xl font-semibold tracking-tight text-zinc-300">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($product->name, 0, 1)) }}</span>
            </div>
        @endif
        @if ($product->isOnSale())
            <span class="badge absolute left-3 top-3 bg-white/95 text-brand-700 shadow-sm ring-1 ring-brand-100">Sale</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        @if ($category)
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">{{ $category->name }}</p>
        @endif
        <{{ $headingLevel }} class="mt-1.5 text-base font-semibold leading-snug text-ink">
            <a href="{{ $product->url() }}" class="after:absolute after:inset-0 focus:outline-none">{{ $product->name }}</a>
        </{{ $headingLevel }}>
        @if ($product->tagline || $product->short_description)
            <p class="mt-2 line-clamp-2 text-sm leading-6 text-zinc-600">{{ $product->tagline ?: $product->short_description }}</p>
        @endif
        <div class="mt-auto flex items-baseline gap-2 pt-4">
            <span class="text-base font-semibold text-ink">{{ $product->formattedPrice() }}</span>
            @if ($product->isOnSale())
                <span class="text-sm text-zinc-400 line-through">{{ $product->formattedRegularPrice() }}</span>
            @endif
            @if ($product->current_version)
                <span class="ml-auto text-xs text-zinc-400">v{{ $product->current_version }}</span>
            @endif
        </div>
    </div>
</article>
