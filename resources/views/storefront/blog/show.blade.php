@extends('storefront.layouts.app')

@section('content')
    @if ($preview)
        <div class="bg-amber-50 text-amber-900"><div class="container-page py-2 text-sm">Preview — this post is not published.</div></div>
    @endif

    <article class="container-page max-w-3xl py-10 sm:py-14">
        @include('storefront.partials.breadcrumbs')
        <header class="mt-6">
            <p class="text-sm text-zinc-500">
                @if ($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time> · @endif
                {{ $post->readingMinutes() }} min read
                @if ($post->author) · {{ $post->author->name }} @endif
            </p>
            <h1 class="mt-3 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="mt-4 text-lg leading-8 text-zinc-600">{{ $post->excerpt }}</p>
            @endif
        </header>

        @if ($cover = $post->getFirstMedia('cover'))
            <img src="{{ $cover->hasGeneratedConversion('large') ? $cover->getUrl('large') : $cover->getUrl() }}" alt="" class="mt-8 aspect-[16/9] w-full rounded-2xl border border-zinc-200 object-cover" width="1600" height="900">
        @endif

        <div class="prose-lamlab mt-10 text-base leading-8">{{ \App\Support\Markdown::render($post->body) }}</div>
    </article>

    @if ($related->isNotEmpty())
        <section class="section border-t border-zinc-200 bg-zinc-50/60">
            <div class="container-page">
                <h2 class="section-title">More resources</h2>
                <div class="mt-8 grid gap-8 md:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ $item->url() }}" class="group block">
                            <p class="text-sm text-zinc-500">{{ $item->published_at->format('j M Y') }}</p>
                            <h3 class="mt-1 font-semibold text-ink group-hover:underline underline-offset-4">{{ $item->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
