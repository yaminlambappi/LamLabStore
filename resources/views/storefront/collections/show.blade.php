@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <p class="eyebrow mt-4">Collection</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $collection->name }}</h1>
            @if ($collection->description)
                <p class="mt-3 max-w-2xl text-zinc-600">{{ $collection->description }}</p>
            @endif
        </div>
    </section>

    <div class="container-page py-10">
        @if ($collection->products->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($collection->products as $product)
                    <x-storefront.product-card :product="$product" heading-level="h2" />
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-zinc-300 px-6 py-14 text-center">
                <h2 class="text-lg font-semibold">This collection is being prepared</h2>
                <a href="{{ route('storefront.products.index') }}" class="btn-secondary mt-6">Browse all products</a>
            </div>
        @endif
    </div>
@endsection
