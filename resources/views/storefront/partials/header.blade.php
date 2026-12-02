@php
    $links = array_values(array_filter([
        ['label' => 'Studio', 'url' => route('storefront.home'), 'active' => request()->routeIs('storefront.home')],
        ['label' => 'Services', 'url' => route('storefront.services.index'), 'active' => request()->routeIs('storefront.services.*')],
        ['label' => 'Portfolio', 'url' => route('storefront.portfolio'), 'active' => request()->routeIs('storefront.portfolio*')],
        in_array('about', $publishedPages, true) ? ['label' => 'About', 'url' => url('/about'), 'active' => request()->is('about', 'pages/about')] : null,
        $navHasPosts ? ['label' => 'Insights', 'url' => route('storefront.blog.index'), 'active' => request()->routeIs('storefront.blog.*')] : null,
    ]));
@endphp
<header @class(['studio-header', 'header-ink' => ($tone ?? 'paper') === 'ink'])>
    <div class="studio-navbar">
        <a class="wordmark" href="{{ route('storefront.home') }}" aria-label="{{ $store->brand_name }} home">
            <img src="{{ $logoUrl }}" alt="" decoding="async" fetchpriority="low" width="32" height="32">
            <span>{{ $store->brand_name }}</span>
        </a>
        <nav class="studio-nav" aria-label="Main">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" @if ($link['active']) aria-current="page" @endif><span class="nav-index" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>{{ $link['label'] }}</a>
            @endforeach
        </nav>
        <div class="header-tools">
            <button type="button" class="motion-toggle" data-motion-toggle aria-pressed="false" aria-label="Pause motion" hidden>
                <span class="motion-glyph" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                <span class="motion-label" data-motion-label>Motion on</span>
            </button>
            <a class="transmit transmit-sm header-cta" href="{{ route('storefront.inquiry') }}"><span>Start a project</span><i aria-hidden="true"></i></a>
            <button type="button" class="nav-toggle" data-nav-toggle aria-label="Menu" aria-expanded="false" aria-controls="mobile-menu">
                <span data-nav-open aria-hidden="true">Index</span>
                <span data-nav-close class="hidden" aria-hidden="true">Close</span>
            </button>
        </div>
    </div>
    <nav id="mobile-menu" class="mobile-index hidden" aria-label="Mobile" data-nav-menu>
        <canvas class="mobile-index-field" data-contour="mobile-index" data-contour-levels="-0.6 0 0.6" data-contour-period="220" aria-hidden="true"></canvas>
        <ol>
            @foreach ($links as $link)
                <li><a href="{{ $link['url'] }}" @if ($link['active']) aria-current="page" @endif><span class="nav-index" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>{{ $link['label'] }}</a></li>
            @endforeach
            <li><a href="{{ route('storefront.contact') }}"><span class="nav-index" aria-hidden="true">{{ sprintf('%02d', count($links) + 1) }}</span>Contact</a></li>
        </ol>
        <div class="mobile-index-foot">
            <a class="transmit" href="{{ route('storefront.inquiry') }}"><span>Start a project</span><i aria-hidden="true"></i></a>
            <button type="button" class="motion-toggle" data-motion-toggle aria-pressed="false" aria-label="Pause motion" hidden>
                <span class="motion-glyph" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                <span class="motion-label" data-motion-label>Motion on</span>
            </button>
        </div>
    </nav>
</header>
