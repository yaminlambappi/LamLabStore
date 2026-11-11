@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">Resources</h1>
            <p class="mt-3 max-w-2xl text-zinc-600">Guides, release notes and practical articles.</p>
        </div>
    </section>

    <div class="container-page py-12">
        @if ($posts->isNotEmpty())
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="group relative flex flex-col">
                        @if ($cover = $post->coverUrl())
                            <img src="{{ $cover }}" alt="" class="aspect-[16/9] w-full rounded-2xl border border-zinc-200 object-cover" loading="lazy" width="960" height="540">
                        @endif
                        <p class="mt-4 text-sm text-zinc-500"><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j M Y') }}</time> · {{ $post->readingMinutes() }} min read</p>
                        <h2 class="mt-2 text-lg font-semibold leading-snug text-ink"><a href="{{ $post->url() }}" class="after:absolute after:inset-0 group-hover:underline underline-offset-4">{{ $post->title }}</a></h2>
                        @if ($post->excerpt)
                            <p class="mt-2 line-clamp-3 text-sm leading-6 text-zinc-600">{{ $post->excerpt }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
            @include('storefront.partials.pagination', ['paginator' => $posts])
        @else
            <div class="rounded-2xl border border-dashed border-zinc-300 px-6 py-14 text-center">
                <h2 class="text-lg font-semibold">No articles yet</h2>
                <a href="{{ route('storefront.products.index') }}" class="btn-secondary mt-6">Browse products</a>
            </div>
        @endif
    </div>
@endsection
