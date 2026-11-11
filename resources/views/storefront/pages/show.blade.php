@extends('storefront.layouts.app')

@section('content')
    @if ($preview)
        <div class="border-b border-amber-200 bg-amber-50 text-amber-900"><div class="container-page flex items-center gap-2 py-2.5 text-sm"><x-storefront.icon name="eye" class="h-4 w-4" /> Preview — this page is a draft and only visible to signed-in staff.</div></div>
    @endif

    <x-storefront.page-header :title="$page->title" :seo="$seo" :narrow="true">
        {{ $page->summary }}
        @if ($page->footer_group === 'legal' && $page->updated_at)
            <span class="mt-3 block text-sm text-muted-soft">Last updated {{ $page->updated_at->format('j F Y') }}</span>
        @endif
    </x-storefront.page-header>

    <div class="container-page max-w-3xl py-12">
        <div class="prose-lamlab text-[16.5px] leading-8">{{ \App\Support\Markdown::render($page->body) }}</div>

        @if ($page->slug === 'support')
            <div class="mt-14 grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['book', 'FAQ', 'Answers to common questions', route('storefront.faq')],
                    ['download', 'Your library', 'Downloads and license keys', route('storefront.account.login')],
                    ['chat', 'Contact support', $store->support_response_time ? 'We usually reply ' . $store->support_response_time : 'Send us a message', route('storefront.contact', ['type' => 'support'])],
                ] as [$icon, $title, $body, $url])
                    <a href="{{ $url }}" class="surface card-hover group block p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white"><x-storefront.icon :name="$icon" class="h-5 w-5" /></span>
                        <span class="mt-4 block font-semibold text-ink">{{ $title }}</span>
                        <span class="mt-1 block text-sm text-muted">{{ $body }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        @if ($page->slug === 'about')
            <div class="surface mt-14 flex flex-col gap-6 p-7 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-ink">See what we've made</h2>
                    <p class="mt-1 text-sm text-muted">Every product page lists exactly what's included before you buy.</p>
                </div>
                <a href="{{ route('storefront.products.index') }}" class="btn-accent shrink-0">Explore products <x-storefront.icon name="arrow-right" class="h-4 w-4" stroke="2" /></a>
            </div>
        @endif
    </div>
@endsection
