@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <p class="eyebrow mt-4">Tag</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $tag->name }}</h1>
        </div>
    </section>

    <div class="container-page py-10">
        @include('storefront.partials.product-grid')
    </div>
@endsection
