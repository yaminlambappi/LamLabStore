@if (! empty($seo->breadcrumbs) && count($seo->breadcrumbs) > 1)
    <nav aria-label="Breadcrumb" class="crumb-trail">
        <ol>
            @foreach ($seo->breadcrumbs as $crumb)
                <li>
                    @if (! $loop->last && $crumb['url'])
                        <a href="{{ $crumb['url'] }}">{{ $crumb['name'] }}</a>
                    @else
                        <span aria-current="page">{{ $crumb['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
