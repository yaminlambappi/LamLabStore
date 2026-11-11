@extends('storefront.layouts.app')

@php
    $discount = $pricing['discount'];
    $individual = $bundle->individualTotalCents();
    $savings = max(0, $individual - $pricing['price_cents']);
@endphp

@section('content')
    @if ($preview)
        <div class="bg-amber-50 text-amber-900"><div class="container-page py-2 text-sm">Preview — this bundle is not published and is only visible to signed-in staff.</div></div>
    @endif

    <div class="container-page pt-8">@include('storefront.partials.breadcrumbs')</div>

    <section class="container-page grid gap-10 pb-16 pt-6 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-7">
            <p class="eyebrow">Bundle · {{ $bundle->products->count() }} products</p>
            <h1 class="mt-3 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">{{ $bundle->name }}</h1>
            @if ($bundle->tagline)
                <p class="mt-3 text-lg leading-7 text-zinc-600">{{ $bundle->tagline }}</p>
            @endif
            @if ($image = $bundle->imageUrl())
                <img src="{{ $image }}" alt="{{ $bundle->name }}" class="mt-8 aspect-[4/3] w-full rounded-2xl border border-zinc-200 object-cover" width="960" height="720">
            @endif
            @if ($bundle->description)
                <div class="prose-lamlab mt-8">{{ \App\Support\Markdown::render($bundle->description) }}</div>
            @endif
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-2xl border border-zinc-200 p-6 lg:sticky lg:top-24">
                <div class="flex flex-wrap items-baseline gap-3">
                    <span class="text-3xl font-semibold tracking-tight text-ink">{{ money($pricing['price_cents']) }}</span>
                    @if ($individual > $pricing['price_cents'])
                        <span class="text-lg text-zinc-400 line-through">{{ money($individual) }}</span>
                    @endif
                </div>
                @if ($savings > 0)
                    <p class="mt-2 text-sm font-medium text-brand-700">You save {{ money($savings) }} compared with buying separately{{ $discount ? ' (including ' . $discount->code . ')' : '' }}.</p>
                @endif
                <p class="mt-2 text-xs text-zinc-500">{{ $store->tax_note }}</p>

                @if ($checkoutUrl)
                    <a href="{{ $checkoutUrl }}" class="btn-accent btn-lg mt-6 w-full" rel="nofollow">Buy the bundle</a>
                    <p class="mt-3 text-center text-xs text-zinc-500">You'll complete payment securely on Gumroad.</p>
                    <details class="mt-5 border-t border-zinc-100 pt-4" @if (request()->filled('code')) open @endif>
                        <summary class="cursor-pointer list-none text-sm font-medium text-zinc-700 hover:text-ink">Have a discount code?</summary>
                        <form method="GET" action="{{ $bundle->url() }}" class="mt-3 flex gap-2">
                            <label for="code" class="sr-only">Discount code</label>
                            <input id="code" name="code" value="{{ request('code') }}" maxlength="50" class="input flex-1 uppercase" placeholder="CODE" autocomplete="off">
                            <button class="btn-secondary">Apply</button>
                        </form>
                        @if ($pricing['error'])
                            <p class="mt-2 text-sm text-red-700" role="alert">{{ $pricing['error'] }}</p>
                        @elseif ($discount)
                            <p class="mt-2 text-sm text-emerald-700" role="status">Code applied — the discount carries over to checkout.</p>
                        @endif
                    </details>
                @else
                    <span class="btn btn-lg mt-6 w-full cursor-not-allowed bg-zinc-100 text-zinc-500" aria-disabled="true">Not available for purchase yet</span>
                @endif

                <h2 class="mt-8 text-sm font-semibold text-ink">Included products</h2>
                <ul class="mt-3 divide-y divide-zinc-100">
                    @foreach ($bundle->products as $product)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <a href="{{ $product->url() }}" class="font-medium text-ink hover:underline underline-offset-4">{{ $product->name }}</a>
                            <span class="text-zinc-500">{{ $product->formattedPrice() }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    @if ($bundle->products->isNotEmpty())
        <section class="section border-t border-zinc-200 bg-zinc-50/60">
            <div class="container-page">
                <h2 class="section-title">What's in the bundle</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($bundle->products as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
