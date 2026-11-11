@extends('storefront.layouts.app')

@section('content')
    @if ($preview)
        <div class="bg-amber-50 text-amber-900"><div class="container-page py-2 text-sm">Preview — this page is a draft and is only visible to signed-in staff.</div></div>
    @endif

    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page max-w-3xl py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $page->title }}</h1>
            @if ($page->summary)
                <p class="mt-3 text-lg text-zinc-600">{{ $page->summary }}</p>
            @endif
            @if ($page->footer_group === 'legal' && $page->updated_at)
                <p class="mt-3 text-sm text-zinc-500">Last updated {{ $page->updated_at->format('j F Y') }}</p>
            @endif
        </div>
    </section>

    <div class="container-page max-w-3xl py-12">
        <div class="prose-lamlab text-base leading-8">{{ \App\Support\Markdown::render($page->body) }}</div>

        @if ($page->slug === 'support')
            <div class="mt-12 grid gap-4 sm:grid-cols-3">
                <a href="{{ route('storefront.faq') }}" class="card block p-5 hover:border-zinc-300"><span class="font-semibold text-ink">FAQ</span><span class="mt-1 block text-sm text-zinc-600">Answers to common questions</span></a>
                <a href="{{ route('storefront.account.login') }}" class="card block p-5 hover:border-zinc-300"><span class="font-semibold text-ink">Your library</span><span class="mt-1 block text-sm text-zinc-600">Downloads and license keys</span></a>
                <a href="{{ route('storefront.contact', ['type' => 'support']) }}" class="card block p-5 hover:border-zinc-300"><span class="font-semibold text-ink">Contact support</span><span class="mt-1 block text-sm text-zinc-600">{{ $store->support_response_time ? 'We usually reply ' . $store->support_response_time : 'Send us a message' }}</span></a>
            </div>
        @endif
    </div>
@endsection
