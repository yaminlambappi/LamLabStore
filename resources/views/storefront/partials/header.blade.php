@php
    $links = array_values(array_filter([
        ['label' => 'Products', 'url' => route('storefront.products.index'), 'active' => request()->routeIs('storefront.products.*', 'storefront.categories.*', 'storefront.tags.*', 'storefront.collections.*')],
        ['label' => 'Bundles', 'url' => route('storefront.bundles.index'), 'active' => request()->routeIs('storefront.bundles.*')],
        $navHasPosts ? ['label' => 'Resources', 'url' => route('storefront.blog.index'), 'active' => request()->routeIs('storefront.blog.*')] : null,
        ['label' => 'Support', 'url' => in_array('support', $publishedPages, true) ? url('/support') : route('storefront.faq'), 'active' => request()->is('support', 'faq', 'contact')],
    ]));
    $customer = auth('customer')->user();
@endphp
<header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/75">
    <div class="container-page flex h-16 items-center gap-6">
        <a href="{{ route('storefront.home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="{{ $store->brand_name }} home">
            <img src="{{ $logoUrl }}" alt="" class="h-8 w-8 rounded-lg" width="32" height="32">
            <span class="text-[17px] font-semibold tracking-tight text-ink">{{ $store->brand_name }}</span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" @class(['rounded-lg px-3 py-2 text-sm font-medium transition-colors', 'text-ink bg-zinc-100' => $link['active'], 'text-zinc-600 hover:text-ink' => ! $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="ml-auto hidden items-center gap-3 md:flex">
            <form action="{{ route('storefront.products.index') }}" method="GET" role="search" class="relative">
                <label for="header-search" class="sr-only">Search products</label>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.45 4.39l3.08 3.08a.75.75 0 11-1.06 1.06l-3.08-3.08A7 7 0 012 9z" clip-rule="evenodd"/></svg>
                <input id="header-search" type="search" name="q" value="{{ request()->routeIs('storefront.products.index') ? request('q') : '' }}" placeholder="Search products" class="input w-56 py-2 pl-9 lg:w-64">
            </form>
            <a href="{{ $customer ? route('storefront.account.library') : route('storefront.account.login') }}" class="btn-ghost">{{ $customer ? 'My library' : 'Sign in' }}</a>
            <a href="{{ route('storefront.products.index') }}" class="btn-primary">Browse products</a>
        </div>

        <button type="button" class="ml-auto inline-flex h-10 w-10 items-center justify-center rounded-lg text-ink hover:bg-zinc-100 md:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu">
            <span class="sr-only">Open menu</span>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-zinc-200 bg-white md:hidden" data-nav-menu>
        <div class="container-page space-y-1 py-4">
            <form action="{{ route('storefront.products.index') }}" method="GET" role="search" class="mb-3">
                <label for="mobile-search" class="sr-only">Search products</label>
                <input id="mobile-search" type="search" name="q" placeholder="Search products" class="input">
            </form>
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="block rounded-lg px-3 py-2.5 text-base font-medium text-ink hover:bg-zinc-100">{{ $link['label'] }}</a>
            @endforeach
            <a href="{{ $customer ? route('storefront.account.library') : route('storefront.account.login') }}" class="block rounded-lg px-3 py-2.5 text-base font-medium text-ink hover:bg-zinc-100">{{ $customer ? 'My library' : 'Sign in to your library' }}</a>
        </div>
    </div>
</header>
