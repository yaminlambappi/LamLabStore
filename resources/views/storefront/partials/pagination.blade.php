@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = collect(range(1, $last))->filter(fn ($p) => $p === 1 || $p === $last || abs($p - $current) <= 1)->values();
        $pill = 'inline-flex h-10 min-w-[2.5rem] items-center justify-center rounded-full px-3 text-sm font-medium transition';
    @endphp
    <nav class="mt-14 flex items-center justify-between gap-3" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="btn-secondary btn-sm rounded-full opacity-50" aria-disabled="true"><x-storefront.icon name="arrow-left" class="h-4 w-4" /> <span class="hidden sm:inline">Previous</span></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn-secondary btn-sm rounded-full" rel="prev"><x-storefront.icon name="arrow-left" class="h-4 w-4" /> <span class="hidden sm:inline">Previous</span></a>
        @endif

        <ol class="flex items-center gap-1">
            @foreach ($pages as $index => $page)
                @if ($index > 0 && $page - $pages[$index - 1] > 1)
                    <li class="px-1 text-muted-soft" aria-hidden="true">…</li>
                @endif
                <li>
                    @if ($page === $current)
                        <span class="{{ $pill }} bg-ink text-white" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="{{ $pill }} text-ink-soft hover:bg-white hover:text-ink" aria-label="Page {{ $page }}">{{ $page }}</a>
                    @endif
                </li>
            @endforeach
        </ol>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn-secondary btn-sm rounded-full" rel="next"><span class="hidden sm:inline">Next</span> <x-storefront.icon name="arrow-right" class="h-4 w-4" /></a>
        @else
            <span class="btn-secondary btn-sm rounded-full opacity-50" aria-disabled="true"><span class="hidden sm:inline">Next</span> <x-storefront.icon name="arrow-right" class="h-4 w-4" /></span>
        @endif
    </nav>
@endif
