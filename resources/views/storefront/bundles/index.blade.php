@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">Bundles</h1>
            <p class="mt-3 max-w-2xl text-zinc-600">Products that work well together, priced lower than buying each one separately.</p>
        </div>
    </section>

    <div class="container-page py-12">
        @if ($bundles->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($bundles as $bundle)
                    <x-storefront.bundle-card :bundle="$bundle" />
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-zinc-300 px-6 py-14 text-center">
                <h2 class="text-lg font-semibold">No bundles available yet</h2>
                <p class="mt-2 text-zinc-600">Bundles will appear here as the catalogue grows.</p>
                <a href="{{ route('storefront.products.index') }}" class="btn-secondary mt-6">Browse products</a>
            </div>
        @endif
    </div>
@endsection
