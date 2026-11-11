@if ($store->announcement_enabled && $store->announcement_text)
    <div class="bg-ink text-white">
        <div class="container-page flex items-center justify-center gap-2 py-2 text-center text-sm">
            @if ($store->announcement_url)
                <a href="{{ $store->announcement_url }}" class="font-medium hover:underline underline-offset-4">{{ $store->announcement_text }} <span aria-hidden="true">→</span></a>
            @else
                <span class="font-medium">{{ $store->announcement_text }}</span>
            @endif
        </div>
    </div>
@endif
