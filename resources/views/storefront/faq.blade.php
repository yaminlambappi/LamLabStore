@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page max-w-3xl py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">Frequently asked questions</h1>
            <p class="mt-3 text-lg text-zinc-600">Can't find what you're looking for? <a href="{{ route('storefront.contact') }}" class="link">Contact us</a>.</p>
        </div>
    </section>

    <div class="container-page max-w-3xl py-12">
        @forelse ($groups as $group)
            <section class="{{ $loop->first ? '' : 'mt-12' }}">
                <h2 class="text-lg font-semibold">{{ $group['label'] }}</h2>
                <div class="mt-4 divide-y divide-zinc-200 rounded-2xl border border-zinc-200">
                    @foreach ($group['items'] as $faq)
                        <details class="group p-5" id="faq-{{ $faq->id }}">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-medium text-ink">
                                {{ $faq->question }}
                                <svg class="h-5 w-5 shrink-0 text-zinc-400 transition-transform group-open:rotate-45" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                            </summary>
                            <div class="prose-lamlab mt-3">{{ \App\Support\Markdown::render($faq->answer) }}</div>
                        </details>
                    @endforeach
                </div>
            </section>
        @empty
            <p class="text-zinc-600">No questions have been published yet. <a href="{{ route('storefront.contact') }}" class="link">Ask us directly</a>.</p>
        @endforelse
    </div>
@endsection
