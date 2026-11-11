{{-- Centered confirmation card used by transactional pages. --}}
@props(['heading', 'body' => null, 'icon' => 'check-circle', 'tone' => 'brand'])
<div class="container-page flex min-h-[60vh] items-center justify-center py-16 sm:py-24">
    <div class="surface w-full max-w-lg p-8 text-center sm:p-10">
        <span @class(['mx-auto flex h-14 w-14 items-center justify-center rounded-2xl', 'bg-canvas text-ink' => $tone === 'muted', 'bg-brand-50 text-brand-700' => $tone !== 'muted'])>
            <x-storefront.icon :name="$icon" class="h-7 w-7" />
        </span>
        <h1 class="display mt-6 text-3xl leading-tight">{{ $heading }}</h1>
        @if ($body)
            <p class="mt-3 text-[15.5px] leading-7 text-muted">{{ $body }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
