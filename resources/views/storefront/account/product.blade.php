@extends('storefront.layouts.app', ['private' => true])

@php
    $grouped = $product->assets->groupBy(fn ($asset) => $asset->version?->version ?? 'Files');
@endphp

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page py-10">
            <a href="{{ route('storefront.account.library') }}" class="text-sm text-zinc-500 hover:text-ink">← Your library</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">{{ $product->name }}</h1>
            @if ($product->current_version)
                <p class="mt-2 text-zinc-600">Current version {{ $product->current_version }}</p>
            @endif
            <div class="mt-5 flex flex-wrap gap-3">
                @if ($product->documentation_url)
                    <a href="{{ $product->documentation_url }}" target="_blank" rel="noopener" class="btn-secondary">Documentation</a>
                @endif
                <a href="{{ $product->url() }}" class="btn-ghost">Product page</a>
            </div>
        </div>
    </section>

    <div class="container-page grid gap-10 py-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <h2 class="text-lg font-semibold">Downloads</h2>
            @forelse ($grouped as $group => $assets)
                <div class="mt-5">
                    @if ($grouped->count() > 1 || $group !== 'Files')
                        <h3 class="mb-2 text-sm font-semibold text-zinc-500">{{ $group === 'Files' ? 'Other files' : 'Version ' . $group }}</h3>
                    @endif
                    <ul class="divide-y divide-zinc-100 rounded-2xl border border-zinc-200">
                        @foreach ($assets as $asset)
                            <li class="flex flex-wrap items-center justify-between gap-4 p-4">
                                <div>
                                    <p class="font-medium text-ink">{{ $asset->title }}</p>
                                    <p class="text-sm text-zinc-500">{{ $asset->typeLabel() }} · {{ $asset->humanSize() }} · {{ $asset->original_name }}</p>
                                </div>
                                <a href="{{ route('storefront.account.download', $asset) }}" class="btn-primary" rel="nofollow">Download</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <div class="mt-5 rounded-2xl border border-dashed border-zinc-300 px-6 py-8 text-sm text-zinc-600">Files for this product are delivered through your Gumroad receipt.</div>
            @endforelse

            @if ($product->installation_instructions)
                <h2 class="mt-12 text-lg font-semibold">Installation</h2>
                <div class="prose-lamlab mt-4">{{ \App\Support\Markdown::render($product->installation_instructions) }}</div>
            @endif

            @if ($product->versions->isNotEmpty())
                <h2 class="mt-12 text-lg font-semibold">Changelog</h2>
                <ol class="mt-4 space-y-6">
                    @foreach ($product->versions as $version)
                        <li>
                            <p class="text-sm font-semibold text-ink">Version {{ $version->version }} <span class="font-normal text-zinc-500">· {{ $version->released_at?->format('j M Y') }}</span></p>
                            @if ($version->release_notes)
                                <div class="prose-lamlab mt-2 text-sm">{{ \App\Support\Markdown::render($version->release_notes) }}</div>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        <aside class="space-y-6 lg:col-span-4">
            @if ($licenseKeys->isNotEmpty())
                <div class="card p-5">
                    <h2 class="font-semibold">License {{ \Illuminate\Support\Str::plural('key', $licenseKeys->count()) }}</h2>
                    @foreach ($licenseKeys as $key)
                        <div class="mt-3 flex items-center gap-2">
                            <code class="min-w-0 flex-1 truncate rounded-lg bg-zinc-100 px-3 py-2 font-mono text-xs text-ink">{{ $key }}</code>
                            <button type="button" class="btn-secondary px-3 py-2 text-xs" data-copy="{{ $key }}">Copy</button>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="card p-5">
                <h2 class="font-semibold">License</h2>
                <p class="mt-2 text-sm text-zinc-600">{{ $product->license_name ?: 'See the product page for license details.' }}</p>
                @if (in_array('licensing', $publishedPages, true))
                    <a href="{{ url('/licensing') }}" class="link mt-2 inline-block text-sm">Licensing terms</a>
                @endif
            </div>
            <div class="card p-5">
                <h2 class="font-semibold">Need help?</h2>
                <p class="mt-2 text-sm text-zinc-600">Contact support with your order reference and the version you're using.</p>
                <a href="{{ route('storefront.contact', ['type' => 'support']) }}" class="btn-secondary mt-4 w-full">Contact support</a>
            </div>
        </aside>
    </div>
@endsection
