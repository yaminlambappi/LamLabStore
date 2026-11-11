@props(['bundle'])
@php
    $image = $bundle->imageUrl();
    $savings = $bundle->savingsCents();
@endphp
<article {{ $attributes->class('group relative flex flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white transition-shadow duration-200 hover:shadow-lg hover:shadow-zinc-200/60') }}>
    @if ($image)
        <div class="aspect-[4/3] overflow-hidden border-b border-zinc-100 bg-zinc-100">
            <img src="{{ $image }}" alt="{{ $bundle->name }}" loading="lazy" decoding="async" width="960" height="720" class="h-full w-full object-cover">
        </div>
    @endif
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center gap-2">
            <span class="badge bg-zinc-100 text-zinc-700">{{ $bundle->products->count() }} products</span>
            @if ($savings > 0)
                <span class="badge bg-brand-50 text-brand-700">Save {{ money($savings) }}</span>
            @endif
        </div>
        <h3 class="mt-3 text-lg font-semibold text-ink">
            <a href="{{ $bundle->url() }}" class="after:absolute after:inset-0">{{ $bundle->name }}</a>
        </h3>
        @if ($bundle->tagline)
            <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $bundle->tagline }}</p>
        @endif
        <ul class="mt-4 space-y-1.5 text-sm text-zinc-600">
            @foreach ($bundle->products->take(4) as $product)
                <li class="flex items-center gap-2"><svg class="h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.58l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>{{ $product->name }}</li>
            @endforeach
            @if ($bundle->products->count() > 4)
                <li class="text-zinc-500">and {{ $bundle->products->count() - 4 }} more</li>
            @endif
        </ul>
        <div class="mt-auto flex items-baseline gap-2 pt-5">
            <span class="text-lg font-semibold text-ink">{{ $bundle->formattedPrice() }}</span>
            @if ($savings > 0)
                <span class="text-sm text-zinc-400 line-through">{{ money($bundle->individualTotalCents()) }}</span>
            @endif
        </div>
    </div>
</article>
