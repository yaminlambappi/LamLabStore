@if ($store->announcement_enabled && $store->announcement_text)
    <div class="bg-ink text-canvas">
        <div class="container-page flex items-center justify-center gap-2 py-2.5 text-center text-[13px]">
            @if ($store->announcement_url)
                <a href="{{ $store->announcement_url }}" class="group inline-flex items-center gap-1.5 font-medium">
                    {{ $store->announcement_text }}
                    <x-storefront.icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" stroke="2" />
                </a>
            @else
                <span class="font-medium">{{ $store->announcement_text }}</span>
            @endif
        </div>
    </div>
@endif
