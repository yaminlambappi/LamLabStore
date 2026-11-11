@if ($paginator->hasPages())
    <nav class="mt-12 flex items-center justify-between gap-4 border-t border-zinc-200 pt-6" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="btn-secondary pointer-events-none opacity-50" aria-disabled="true">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn-secondary" rel="prev">Previous</a>
        @endif

        <span class="text-sm text-zinc-500">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn-secondary" rel="next">Next</a>
        @else
            <span class="btn-secondary pointer-events-none opacity-50" aria-disabled="true">Next</span>
        @endif
    </nav>
@endif
