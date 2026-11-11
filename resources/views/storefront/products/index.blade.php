@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $title }}</h1>
            @if ($activeCategory?->description)
                <div class="prose-lamlab mt-3 max-w-2xl">{{ \App\Support\Markdown::render($activeCategory->description) }}</div>
            @elseif (! $term && ! $activeTag)
                <p class="mt-3 max-w-2xl text-zinc-600">Templates, starter kits, SaaS boilerplates, business systems and design assets — each with live previews where available, clear licensing and documentation.</p>
            @endif

            <form action="{{ route('storefront.products.index') }}" method="GET" role="search" class="mt-6 flex max-w-xl gap-2">
                <label for="catalog-search" class="sr-only">Search products</label>
                <input id="catalog-search" type="search" name="q" value="{{ $term }}" placeholder="Search by name, technology or category" class="input flex-1 py-3">
                @if ($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory->slug }}">@endif
                <button class="btn-primary px-5">Search</button>
            </form>
        </div>
    </section>

    <div class="container-page grid gap-10 py-10 lg:grid-cols-12">
        <aside class="lg:col-span-3" aria-label="Filters">
            <div class="space-y-8 lg:sticky lg:top-24">
                <div>
                    <h2 class="text-sm font-semibold text-ink">Categories</h2>
                    <ul class="mt-3 space-y-1 text-sm">
                        <li><a href="{{ route('storefront.products.index', array_filter(['q' => $term])) }}" @class(['block rounded-lg px-3 py-2', 'bg-zinc-100 font-medium text-ink' => ! $activeCategory, 'text-zinc-600 hover:bg-zinc-50 hover:text-ink' => $activeCategory])>All products</a></li>
                        @foreach ($categories as $category)
                            <li><a href="{{ route('storefront.products.index', array_filter(['category' => $category->slug, 'q' => $term])) }}" @class(['block rounded-lg px-3 py-2', 'bg-zinc-100 font-medium text-ink' => $activeCategory?->id === $category->id, 'text-zinc-600 hover:bg-zinc-50 hover:text-ink' => $activeCategory?->id !== $category->id])>{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                @if ($tags->isNotEmpty())
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Tags</h2>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                                <a href="{{ route('storefront.products.index', array_filter(['tag' => $tag->slug, 'category' => $activeCategory?->slug])) }}" @class(['badge border px-3 py-1', 'border-ink bg-ink text-white' => $activeTag?->id === $tag->id, 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300' => $activeTag?->id !== $tag->id])>{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if ($activeCategory || $activeTag || $term)
                    <a href="{{ route('storefront.products.index') }}" class="link text-sm">Clear all filters</a>
                @endif
            </div>
        </aside>

        <div class="lg:col-span-9">
            @include('storefront.partials.product-grid')

            @if ($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-zinc-300 px-6 py-14 text-center">
                    <h2 class="text-lg font-semibold">No products match {{ $term ? '“' . $term . '”' : 'these filters' }}</h2>
                    <p class="mt-2 text-zinc-600">Try a broader search, check the spelling, or browse by category.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('storefront.products.index') }}" class="btn-secondary">View all products</a>
                        <a href="{{ route('storefront.contact') }}" class="btn-ghost">Ask us a question</a>
                    </div>
                </div>

                @if ($suggestions->isNotEmpty())
                    <h2 class="mt-12 text-lg font-semibold">You might be interested in</h2>
                    <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($suggestions as $product)
                            <x-storefront.product-card :product="$product" />
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
