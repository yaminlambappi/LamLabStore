@if (! empty($seo->breadcrumbs) && count($seo->breadcrumbs) > 1)
    <nav aria-label="Breadcrumb" class="text-sm">
        <ol class="flex flex-wrap items-center gap-1.5 text-zinc-500">
            @foreach ($seo->breadcrumbs as $crumb)
                <li class="flex items-center gap-1.5">
                    @if (! $loop->last && $crumb['url'])
                        <a href="{{ $crumb['url'] }}" class="hover:text-ink">{{ $crumb['name'] }}</a>
                        <svg class="h-3.5 w-3.5 text-zinc-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.17 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
                    @else
                        <span class="text-zinc-700" aria-current="page">{{ $crumb['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
