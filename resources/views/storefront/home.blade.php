@extends('storefront.layouts.app')

@php
    $primaryUrl = $homepage->hero_primary_url ?: route('storefront.products.index');
    $secondaryUrl = $homepage->hero_secondary_url ?: route('storefront.bundles.index');
    $showcase = $featured->isNotEmpty() ? $featured : $latest;
    $heroCard = $showcase->first();
    $heroRows = $showcase->slice(1, 2);
    $latestOnly = $latest->reject(fn ($p) => $featured->contains('id', $p->id))->take(3);
    $hasCatalog = $featured->isNotEmpty() || $latest->isNotEmpty();
    $propIcons = ['sparkles', 'book', 'bolt', 'shield', 'refresh', 'grid'];
    // Column counts that avoid a lone card on the last row.
    $productCols = fn (int $count) => match (true) {
        $count % 4 === 0 && $count % 3 !== 0 => 'xl:grid-cols-4',
        default => 'lg:grid-cols-3',
    };
    $categoryCols = fn (int $count) => match (true) {
        $count <= 2 => 'lg:grid-cols-2',
        $count === 3, $count === 6, $count === 9 => 'lg:grid-cols-3',
        $count === 5 => 'lg:grid-cols-3 xl:grid-cols-5',
        default => 'lg:grid-cols-4',
    };
@endphp

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -right-40 -top-40 h-[34rem] w-[34rem] rounded-full bg-brand-100/50 blur-3xl" aria-hidden="true"></div>
        <div class="container-page relative grid grid-cols-1 items-center gap-14 pb-16 pt-12 sm:pb-24 sm:pt-20 lg:grid-cols-12 lg:gap-10">
            <div class="min-w-0 lg:col-span-7">
                <p class="eyebrow rounded-full bg-white px-3.5 py-1.5 shadow-soft ring-1 ring-line/70">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500" aria-hidden="true"></span>
                    {{ $homepage->hero_eyebrow }}
                </p>
                <h1 class="display mt-7 text-[2.6rem] leading-[1.05] sm:text-6xl lg:text-[4.25rem]">{{ $homepage->hero_title }}</h1>
                <p class="lead mt-6 max-w-xl">{{ $homepage->hero_subtitle }}</p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $primaryUrl }}" class="btn-accent btn-lg">
                        {{ $homepage->hero_primary_label }}
                        <x-storefront.icon name="arrow-right" class="h-4 w-4" stroke="2" />
                    </a>
                    <a href="{{ $secondaryUrl }}" class="btn-secondary btn-lg">{{ $homepage->hero_secondary_label }}</a>
                </div>
                <ul class="mt-10 grid gap-3 text-sm text-ink-soft sm:flex sm:flex-wrap sm:gap-x-6">
                    @foreach ([['lock', 'Secure checkout by Gumroad'], ['bolt', 'Instant digital delivery'], ['book', 'Documentation included']] as [$icon, $point])
                        <li class="flex items-center gap-2">
                            <x-storefront.icon :name="$icon" class="h-[1.125rem] w-[1.125rem] text-brand-600" />
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>

                @if ($categories->isNotEmpty())
                    <div class="mt-10 flex flex-wrap items-center gap-2">
                        <span class="mr-1 text-sm text-muted">Explore</span>
                        @foreach ($categories->take(6) as $category)
                            <a href="{{ $category->url() }}" class="chip">{{ $category->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="min-w-0 lg:col-span-5">
                @if ($heroCard)
                    <div class="relative mx-auto max-w-md lg:ml-auto lg:mr-0">
                        <x-storefront.product-card :product="$heroCard" :eager="true" />
                        @if ($heroRows->isNotEmpty())
                            <div class="mt-4 space-y-3 sm:-ml-10 lg:-ml-16">
                                @foreach ($heroRows as $product)
                                    <x-storefront.product-row :product="$product" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                @elseif (! empty($homepage->value_props))
                    <div class="surface mx-auto max-w-md space-y-2 p-3 lg:ml-auto lg:mr-0">
                        @foreach ($homepage->value_props as $prop)
                            <div class="flex items-start gap-4 rounded-2xl p-4 {{ $loop->first ? 'bg-canvas' : '' }}">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                                    <x-storefront.icon :name="$propIcons[$loop->index % count($propIcons)]" class="h-5 w-5" />
                                </span>
                                <div>
                                    <p class="font-semibold text-ink">{{ $prop['title'] }}</p>
                                    <p class="mt-1 text-sm leading-6 text-muted">{{ $prop['body'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Value propositions --}}
    @if ($hasCatalog && ! empty($homepage->value_props))
        <section class="border-y border-line/80 bg-white/60">
            <div class="container-page grid gap-8 py-12 sm:grid-cols-2 lg:grid-cols-4 lg:gap-10">
                @foreach ($homepage->value_props as $prop)
                    <div class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                            <x-storefront.icon :name="$propIcons[$loop->index % count($propIcons)]" class="h-5 w-5" />
                        </span>
                        <div>
                            <h2 class="text-[15px] font-semibold text-ink">{{ $prop['title'] }}</h2>
                            <p class="mt-1.5 text-sm leading-6 text-muted">{{ $prop['body'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if (! $hasCatalog)
        <section class="section border-t border-line/80">
            <div class="container-page max-w-2xl text-center">
                <p class="eyebrow">Coming soon</p>
                <h2 class="section-title mt-3">Our first products are almost ready</h2>
                <p class="lead mt-4">We're putting the finishing touches on the catalogue. Subscribe below to hear when products launch.</p>
            </div>
        </section>
    @endif

    {{-- Featured products --}}
    @if ($featured->isNotEmpty())
        <section class="section">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['eyebrow' => 'Featured', 'title' => 'Start with our flagship products', 'link' => route('storefront.products.index'), 'linkLabel' => 'View all products'])
                <div class="mt-10 grid gap-6 sm:grid-cols-2 {{ $productCols($featured->count()) }}">
                    @foreach ($featured as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Categories --}}
    @if ($categories->isNotEmpty())
        <section class="section border-t border-line/80 bg-white/50">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['eyebrow' => 'Categories', 'title' => 'Find what you’re building'])
                <div class="mt-10 grid gap-4 sm:grid-cols-2 {{ $categoryCols($categories->count()) }}">
                    @foreach ($categories as $category)
                        <x-storefront.category-card :category="$category" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Best sellers --}}
    @if ($bestSellers->isNotEmpty())
        <section class="section">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['eyebrow' => 'Popular', 'title' => 'Best sellers'])
                <div class="mt-10 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($bestSellers as $product)
                        <x-storefront.product-row :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Recently published --}}
    @if ($latestOnly->isNotEmpty())
        <section class="section border-t border-line/80">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['eyebrow' => 'New', 'title' => 'Recently published', 'link' => route('storefront.products.index', ['sort' => 'newest']), 'linkLabel' => 'See what’s new'])
                <div class="mt-10 grid gap-6 sm:grid-cols-2 {{ $productCols($latestOnly->count()) }}">
                    @foreach ($latestOnly as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Curated collections --}}
    @foreach ($collections as $collection)
        <section class="section border-t border-line/80">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['eyebrow' => 'Collection', 'title' => $collection->name, 'intro' => $collection->description, 'link' => $collection->url(), 'linkLabel' => 'View collection'])
                <div class="mt-10 grid gap-6 sm:grid-cols-2 {{ $productCols($collection->products->take(3)->count()) }}">
                    @foreach ($collection->products->take(3) as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    {{-- Bundles --}}
    @if ($bundles->isNotEmpty())
        <section class="section border-t border-line/80 bg-white/50">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['eyebrow' => 'Bundles', 'title' => 'Get more for less', 'link' => route('storefront.bundles.index'), 'linkLabel' => 'All bundles'])
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($bundles as $bundle)
                        <x-storefront.bundle-card :bundle="$bundle" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Studio introduction --}}
    <section class="section border-t border-line/80">
        <div class="container-page grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <p class="eyebrow">{{ $homepage->why_title }}</p>
                <h2 class="section-title mt-3">{{ $homepage->why_intro }}</h2>
                <a href="{{ in_array('about', $publishedPages, true) ? url('/about') : route('storefront.contact') }}" class="btn-secondary mt-8">
                    {{ in_array('about', $publishedPages, true) ? 'About the studio' : 'Get in touch' }}
                </a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                @foreach (array_merge($homepage->why_items, [
                    ['title' => $homepage->quality_title, 'body' => $homepage->quality_body],
                    ['title' => $homepage->support_title, 'body' => $homepage->support_body],
                ]) as $item)
                    <div class="surface-flat p-6">
                        <span class="font-display text-sm font-medium text-brand-600">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-3 font-semibold text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-muted">{{ $item['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How buying works (factual) --}}
    <section class="section border-t border-line/80 bg-white/50">
        <div class="container-page">
            @include('storefront.partials.section-heading', ['eyebrow' => 'Buying from LamLab', 'title' => 'Simple, secure and instant'])
            <ol class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['eye', 'Preview first', 'Read what’s included, check the requirements and open the live preview where available.'],
                    ['lock', 'Pay securely', 'Checkout is handled by Gumroad. We never see or store your card details.'],
                    ['download', 'Download instantly', 'Your files are available as soon as Gumroad confirms the payment.'],
                    ['refresh', 'Keep it current', 'Your library keeps downloads, documentation, license keys and updates together.'],
                ] as [$icon, $title, $body])
                    <li class="surface p-6">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-600 text-white shadow-soft">
                            <x-storefront.icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-semibold text-ink"><span class="sr-only">Step {{ $loop->iteration }}: </span>{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-muted">{{ $body }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Testimonials (only genuine, published ones) --}}
    @if ($testimonials->isNotEmpty())
        <section class="section border-t border-line/80">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['eyebrow' => 'Customers', 'title' => 'What customers say'])
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="surface flex flex-col p-7">
                            <span class="font-display text-5xl leading-none text-brand-300" aria-hidden="true">“</span>
                            <blockquote class="mt-2 flex-1 text-[15.5px] leading-7 text-ink-soft">{{ $testimonial->quote }}</blockquote>
                            <figcaption class="mt-6 flex items-center gap-3 border-t border-line-soft pt-5 text-sm">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-canvas font-semibold text-ink">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($testimonial->name, 0, 1)) }}</span>
                                <span>
                                    <span class="block font-semibold text-ink">{{ $testimonial->name }}</span>
                                    @if ($testimonial->role || $testimonial->company)
                                        <span class="block text-muted">{{ collect([$testimonial->role, $testimonial->company])->filter()->implode(', ') }}</span>
                                    @endif
                                    @if ($testimonial->product)
                                        <a href="{{ $testimonial->product->url() }}" class="mt-0.5 block text-muted hover:text-ink">on {{ $testimonial->product->name }}</a>
                                    @endif
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Newsletter --}}
    @if ($homepage->show_newsletter && $integrations->newsletter_enabled)
        <section class="section border-t border-line/80" id="newsletter-home">
            <div class="container-page">
                <div class="surface grid gap-8 p-8 sm:p-12 lg:grid-cols-2 lg:items-center lg:gap-16">
                    <div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700"><x-storefront.icon name="mail" class="h-6 w-6" /></span>
                        <h2 class="section-title mt-6">{{ $integrations->newsletter_title }}</h2>
                        <p class="lead mt-3">{{ $integrations->newsletter_body }}</p>
                    </div>
                    <div class="lg:justify-self-end lg:w-full lg:max-w-md">
                        @include('storefront.partials.newsletter-form', ['source' => 'homepage', 'compact' => true, 'hideHeading' => true])
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Call to action --}}
    <section class="pb-16 sm:pb-24">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-[2rem] bg-ink px-8 py-14 sm:px-14 sm:py-16">
                <div class="pointer-events-none absolute -bottom-32 -right-24 h-80 w-80 rounded-full bg-brand-500/25 blur-3xl" aria-hidden="true"></div>
                <div class="relative flex flex-col items-start gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-xl">
                        <h2 class="display text-3xl leading-tight text-white sm:text-4xl">{{ $homepage->cta_title }}</h2>
                        <p class="mt-3 text-base leading-7 text-canvas/70">{{ $homepage->cta_body }}</p>
                    </div>
                    <a href="{{ $homepage->cta_url ?: route('storefront.products.index') }}" class="btn btn-lg shrink-0 bg-white text-ink hover:bg-canvas">
                        {{ $homepage->cta_label }}
                        <x-storefront.icon name="arrow-right" class="h-4 w-4" stroke="2" />
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
