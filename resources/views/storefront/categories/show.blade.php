@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page grid items-center gap-8 py-10 sm:py-14 lg:grid-cols-12">
            <div class="lg:col-span-8">
                @include('storefront.partials.breadcrumbs')
                <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $category->name }}</h1>
                @if ($category->description)
                    <div class="prose-lamlab mt-3 max-w-2xl">{{ \App\Support\Markdown::render($category->description) }}</div>
                @endif
                @if ($category->children->isNotEmpty())
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ($category->children as $child)
                            <a href="{{ $child->url() }}" class="badge border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-zinc-300">{{ $child->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
            @if ($image = $category->imageUrl())
                <div class="lg:col-span-4">
                    <img src="{{ $image }}" alt="" class="aspect-[16/10] w-full rounded-2xl border border-zinc-200 object-cover" width="960" height="600">
                </div>
            @endif
        </div>
    </section>

    <div class="container-page py-10">
        @include('storefront.partials.product-grid')

        @if ($products->isEmpty())
            <div class="rounded-2xl border border-dashed border-zinc-300 px-6 py-14 text-center">
                <h2 class="text-lg font-semibold">No products in this category yet</h2>
                <p class="mt-2 text-zinc-600">New products are added regularly.</p>
                <a href="{{ route('storefront.products.index') }}" class="btn-secondary mt-6">Browse all products</a>
            </div>
        @endif
    </div>
@endsection
