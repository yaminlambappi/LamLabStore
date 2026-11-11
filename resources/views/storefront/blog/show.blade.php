@extends('storefront.layouts.app')

@section('content')
    @if ($preview)
        <div class="border-b border-amber-200 bg-amber-50 text-amber-900"><div class="container-page flex items-center gap-2 py-2.5 text-sm"><x-storefront.icon name="eye" class="h-4 w-4" /> Preview — this post is not published.</div></div>
    @endif

    <article>
        <header class="container-page max-w-3xl pt-8 sm:pt-10">
            @include('storefront.partials.breadcrumbs')
            <p class="caption mt-10">
                @if ($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time> · @endif
                {{ $post->readingMinutes() }} min read
                @if ($post->author) · {{ $post->author->name }} @endif
            </p>
            <h1 class="display mt-4 text-4xl leading-[1.1] sm:text-[3.25rem]">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="lead mt-5">{{ $post->excerpt }}</p>
            @endif
        </header>

        @if ($cover = $post->getFirstMedia('cover'))
            <div class="container-page mt-10 max-w-5xl">
                <div class="surface p-3">
                    <img src="{{ $cover->hasGeneratedConversion('large') ? $cover->getUrl('large') : $cover->getUrl() }}" alt="" class="aspect-[16/9] w-full rounded-2xl object-cover" width="1600" height="900">
                </div>
            </div>
        @endif

        <div class="container-page max-w-3xl py-12">
            <div class="prose-lamlab text-[17px] leading-8">{{ \App\Support\Markdown::render($post->body) }}</div>
            <div class="mt-14 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
                <a href="{{ route('storefront.blog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-soft hover:text-ink"><x-storefront.icon name="arrow-left" class="h-4 w-4" /> All resources</a>
                <a href="{{ route('storefront.products.index') }}" class="btn-secondary btn-sm">Browse products</a>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="section border-t border-line/80 bg-white/50">
            <div class="container-page">
                @include('storefront.partials.section-heading', ['title' => 'More resources'])
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $item)
                        <x-storefront.post-card :post="$item" heading-level="h3" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
