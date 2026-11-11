@props(['icon' => 'search', 'title', 'body' => null])
<div {{ $attributes->class('surface-flat flex flex-col items-center px-6 py-14 text-center') }}>
    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
        <x-storefront.icon :name="$icon" class="h-6 w-6" />
    </span>
    <h2 class="mt-5 text-lg font-semibold text-ink">{{ $title }}</h2>
    @if ($body)
        <p class="mt-2 max-w-md text-muted">{{ $body }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-7 flex flex-wrap justify-center gap-3">{{ $slot }}</div>
    @endif
</div>
