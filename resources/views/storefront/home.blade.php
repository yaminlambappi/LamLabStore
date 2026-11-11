@extends('storefront.layouts.app')

@php
    $primaryUrl = $homepage->hero_primary_url ?: route('storefront.products.index');
    $secondaryUrl = $homepage->hero_secondary_url ?: route('storefront.bundles.index');
    $heroProducts = $featured->filter(fn ($p) => $p->getFirstMedia('cover'))->take(3);
    $latestOnly = $latest->reject(fn ($p) => $featured->contains('id', $p->id))->take(3);
    $hasCatalog = $featured->isNotEmpty() || $latest->isNotEmpty();
@endphp

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-zinc-200">
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,#f4f4f5_1px,transparent_1px),linear-gradient(to_bottom,#f4f4f5_1px,transparent_1px)] bg-[size:48px_48px] [mask-image:radial-gradient(ellipse_at_top_left,black_35%,transparent_75%)]" aria-hidden="true"></div>
        <div class="container-page grid items-center gap-12 py-16 sm:py-24 lg:grid-cols-12">
            <div class="{{ $heroProducts->isNotEmpty() ? 'lg:col-span-6' : 'lg:col-span-9' }}">
                <p class="eyebrow">{{ $homepage->hero_eyebrow }}</p>
                <h1 class="mt-4 text-4xl font-semibold leading-[1.08] tracking-tightest text-ink sm:text-5xl lg:text-[3.5rem]">{{ $homepage->hero_title }}</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-zinc-600">{{ $homepage->hero_subtitle }}</p>
                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="{{ $primaryUrl }}" class="btn-primary btn-lg">{{ $homepage->hero_primary_label }}</a>
                    <a href="{{ $secondaryUrl }}" class="btn-secondary btn-lg">{{ $homepage->hero_secondary_label }}</a>
                </div>
                <ul class="mt-10 flex flex-wrap gap-x-6 gap-y-2 text-sm text-zinc-600">
                    @foreach (['Secure checkout by Gumroad', 'Instant digital delivery', 'Documentation included'] as $point)
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.58l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>

            @if ($heroProducts->isNotEmpty())
                <div class="lg:col-span-6">
                    <div class="grid grid-cols-6 gap-4">
                        @foreach ($heroProducts as $product)
                            @php($media = $product->getFirstMedia('cover'))
                            <a href="{{ $product->url() }}" @class([
                                'group overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm',
                                'col-span-6' => $heroProducts->count() === 1,
                                'col-span-6 sm:col-span-4' => $heroProducts->count() > 1 && $loop->first,
                                'col-span-3 sm:col-span-2' => $heroProducts->count() > 1 && ! $loop->first,
                            ])>
                                <img src="{{ $media->hasGeneratedConversion('card') ? $media->getUrl('card') : $media->getUrl() }}" alt="{{ $product->name }}" class="aspect-[4/3] h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]" width="960" height="720" @if (! $loop->first) loading="lazy" @endif>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Value propositions --}}
    @if (! empty($homepage->value_props))
        <section class="border-b border-zinc-200 bg-zinc-50/60">
            <div class="container-page grid gap-8 py-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($homepage->value_props as $prop)
                    <div>
                        <h2 class="text-sm font-semibold text-ink">{{ $prop['title'] }}</h2>
                        <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $prop['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if (! $hasCatalog)
        <section class="section">
            <div class="container-page max-w-2xl text-center">
                <p class="eyebrow">Coming soon</p>
                <h2 class="mt-3 section-title">Our first products are almost ready</h2>
                <p class="mt-4 text-zinc-600">We're putting the finishing touches on the catalogue. Subscribe below to hear when products launch.</p>
            </div>
        </section>
    @endif

    {{-- Featured products --}}
    @if ($featured->isNotEmpty())
        <section class="section">
            <div class="container-page">
                <div class="flex items-end justify-between gap-6">
                    <div>
                        <p class="eyebrow">Featured</p>
                        <h2 class="mt-2 section-title">Start with our flagship products</h2>
                    </div>
                    <a href="{{ route('storefront.products.index') }}" class="link hidden shrink-0 text-sm sm:inline">View all products →</a>
                </div>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featured as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Categories --}}
    @if ($categories->isNotEmpty())
        <section class="section border-t border-zinc-200 bg-zinc-50/60">
            <div class="container-page">
                <p class="eyebrow">Categories</p>
                <h2 class="mt-2 section-title">Find what you're building</h2>
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($categories as $category)
                        <a href="{{ $category->url() }}" class="group flex flex-col rounded-2xl border border-zinc-200 bg-white p-5 transition-colors hover:border-zinc-300">
                            @if ($image = $category->imageUrl())
                                <img src="{{ $image }}" alt="" class="mb-4 aspect-[16/10] w-full rounded-xl object-cover" loading="lazy" width="960" height="600">
                            @endif
                            <span class="font-semibold text-ink">{{ $category->name }}</span>
                            <span class="mt-1 text-sm text-zinc-500">{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Best sellers --}}
    @if ($bestSellers->isNotEmpty())
        <section class="section">
            <div class="container-page">
                <p class="eyebrow">Popular</p>
                <h2 class="mt-2 section-title">Best sellers</h2>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($bestSellers as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Recently published --}}
    @if ($latestOnly->isNotEmpty())
        <section class="section {{ $bestSellers->isNotEmpty() ? 'border-t border-zinc-200' : '' }}">
            <div class="container-page">
                <div class="flex items-end justify-between gap-6">
                    <div>
                        <p class="eyebrow">New</p>
                        <h2 class="mt-2 section-title">Recently published</h2>
                    </div>
                    <a href="{{ route('storefront.products.index', ['sort' => 'newest']) }}" class="link hidden shrink-0 text-sm sm:inline">See what's new →</a>
                </div>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestOnly as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Collections --}}
    @foreach ($collections as $collection)
        <section class="section border-t border-zinc-200">
            <div class="container-page">
                <div class="flex items-end justify-between gap-6">
                    <div>
                        <p class="eyebrow">Collection</p>
                        <h2 class="mt-2 section-title">{{ $collection->name }}</h2>
                        @if ($collection->description)
                            <p class="mt-3 max-w-2xl text-zinc-600">{{ $collection->description }}</p>
                        @endif
                    </div>
                    <a href="{{ $collection->url() }}" class="link hidden shrink-0 text-sm sm:inline">View collection →</a>
                </div>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($collection->products->take(3) as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    {{-- Bundles --}}
    @if ($bundles->isNotEmpty())
        <section class="section border-t border-zinc-200 bg-zinc-50/60">
            <div class="container-page">
                <div class="flex items-end justify-between gap-6">
                    <div>
                        <p class="eyebrow">Bundles</p>
                        <h2 class="mt-2 section-title">Get more for less</h2>
                    </div>
                    <a href="{{ route('storefront.bundles.index') }}" class="link hidden shrink-0 text-sm sm:inline">All bundles →</a>
                </div>
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($bundles as $bundle)
                        <x-storefront.bundle-card :bundle="$bundle" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Why LamLab --}}
    <section class="section border-t border-zinc-200">
        <div class="container-page grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <p class="eyebrow">{{ $homepage->why_title }}</p>
                <h2 class="mt-2 section-title">{{ $homepage->why_intro }}</h2>
            </div>
            <div class="grid gap-8 sm:grid-cols-2 lg:col-span-7">
                @foreach ($homepage->why_items as $item)
                    <div>
                        <h3 class="font-semibold text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $item['body'] }}</p>
                    </div>
                @endforeach
                <div>
                    <h3 class="font-semibold text-ink">{{ $homepage->quality_title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $homepage->quality_body }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-ink">{{ $homepage->support_title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $homepage->support_body }} <a href="{{ route('storefront.contact') }}" class="link">Contact us</a></p>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials (only genuine, published ones) --}}
    @if ($testimonials->isNotEmpty())
        <section class="section border-t border-zinc-200 bg-zinc-50/60">
            <div class="container-page">
                <p class="eyebrow">Customers</p>
                <h2 class="mt-2 section-title">What customers say</h2>
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="card flex flex-col p-6">
                            <blockquote class="flex-1 text-[15px] leading-7 text-zinc-700">“{{ $testimonial->quote }}”</blockquote>
                            <figcaption class="mt-5 border-t border-zinc-100 pt-4 text-sm">
                                <span class="font-semibold text-ink">{{ $testimonial->name }}</span>
                                @if ($testimonial->role || $testimonial->company)
                                    <span class="block text-zinc-500">{{ collect([$testimonial->role, $testimonial->company])->filter()->implode(', ') }}</span>
                                @endif
                                @if ($testimonial->product)
                                    <a href="{{ $testimonial->product->url() }}" class="mt-1 block text-zinc-500 hover:text-ink">on {{ $testimonial->product->name }}</a>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Newsletter --}}
    @if ($homepage->show_newsletter && $integrations->newsletter_enabled)
        <section class="section border-t border-zinc-200" id="newsletter-home">
            <div class="container-page">
                <div class="rounded-3xl border border-zinc-200 bg-white p-8 sm:p-12 lg:flex lg:items-center lg:justify-between lg:gap-12">
                    <div class="max-w-xl">
                        @include('storefront.partials.newsletter-form', ['source' => 'homepage'])
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Call to action --}}
    <section class="border-t border-zinc-200 bg-ink">
        <div class="container-page flex flex-col items-start gap-6 py-16 sm:py-20 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ $homepage->cta_title }}</h2>
                <p class="mt-3 text-zinc-300">{{ $homepage->cta_body }}</p>
            </div>
            <a href="{{ $homepage->cta_url ?: route('storefront.products.index') }}" class="btn btn-lg shrink-0 bg-white text-ink hover:bg-zinc-100">{{ $homepage->cta_label }}</a>
        </div>
    </section>
@endsection
