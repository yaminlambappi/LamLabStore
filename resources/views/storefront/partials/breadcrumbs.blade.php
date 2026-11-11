@if (! empty($seo->breadcrumbs) && count($seo->breadcrumbs) > 1)
    <nav aria-label="Breadcrumb" class="text-[13px]">
        <ol class="flex flex-wrap items-center gap-1.5 text-muted">
            @foreach ($seo->breadcrumbs as $crumb)
                <li class="flex min-w-0 items-center gap-1.5">
                    @if (! $loop->last && $crumb['url'])
                        <a href="{{ $crumb['url'] }}" class="rounded transition-colors hover:text-ink">{{ $crumb['name'] }}</a>
                        <x-storefront.icon name="chevron-right" class="h-3.5 w-3.5 shrink-0 text-line-strong" stroke="2" />
                    @else
                        <span class="truncate text-ink-soft" aria-current="page">{{ $crumb['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
