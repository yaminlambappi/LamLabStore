@extends('storefront.layouts.app')

@section('content')
    <x-storefront.page-header title="Resources" eyebrow="Journal" :seo="$seo">
        Guides, release notes and practical articles from the studio.
    </x-storefront.page-header>

    <div class="container-page py-12">
        @if ($posts->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-storefront.post-card :post="$post" />
                @endforeach
            </div>
            @include('storefront.partials.pagination', ['paginator' => $posts])
        @else
            <x-storefront.empty-state icon="book" title="No articles yet" body="We're writing our first guides.">
                <a href="{{ route('storefront.products.index') }}" class="btn-secondary">Browse products</a>
            </x-storefront.empty-state>
        @endif
    </div>
@endsection
