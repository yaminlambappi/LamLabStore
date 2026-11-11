@php
    $links = array_values(array_filter([
        ['label' => 'Bundles', 'url' => route('storefront.bundles.index'), 'active' => request()->routeIs('storefront.bundles.*')],
        $navHasPosts ? ['label' => 'Resources', 'url' => route('storefront.blog.index'), 'active' => request()->routeIs('storefront.blog.*')] : null,
        ['label' => 'Support', 'url' => in_array('support', $publishedPages, true) ? url('/support') : route('storefront.faq'), 'active' => request()->is('support', 'faq', 'contact')],
    ]));
    $productsActive = request()->routeIs('storefront.products.*', 'storefront.categories.*', 'storefront.tags.*', 'storefront.collections.*');
    $customer = auth('customer')->user();
    $navLink = 'inline-flex h-10 items-center gap-1 rounded-full px-4 text-[14px] font-medium transition-colors duration-200';
@endphp
<header class="sticky top-0 z-40 border-b border-line/70 bg-canvas/85 backdrop-blur-md supports-[backdrop-filter]:bg-canvas/75">
    <div class="container-page flex h-[4.25rem] items-center gap-4 lg:gap-8">
        <a href="{{ route('storefront.home') }}" class="flex shrink-0 items-center gap-2.5 rounded-lg" aria-label="{{ $store->brand_name }} home">
            <img src="{{ $logoUrl }}" alt="" class="h-8 w-8 rounded-[0.6rem]" width="32" height="32">
            <span class="text-[17px] font-semibold tracking-tight text-ink">{{ $store->brand_name }}</span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-trigger aria-expanded="false" aria-controls="products-menu"
                    @class([$navLink, 'bg-white text-ink shadow-soft ring-1 ring-line/70' => $productsActive, 'text-ink-soft hover:bg-white/70 hover:text-ink' => ! $productsActive])>
                    Products
                    <x-storefront.icon name="chevron-down" class="h-4 w-4 transition-transform duration-200" stroke="2" />
                </button>
                <div id="products-menu" data-dropdown-menu hidden
                    class="absolute left-0 top-full z-50 mt-2 w-72 origin-top-left rounded-2xl bg-white p-2 shadow-card-hover ring-1 ring-line/70">
                    <a href="{{ route('storefront.products.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-canvas">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-storefront.icon name="grid" class="h-[1.125rem] w-[1.125rem]" /></span>
                        <span><span class="block text-sm font-semibold text-ink">All products</span><span class="block text-xs text-muted">Browse the full catalogue</span></span>
                    </a>
                    <a href="{{ route('storefront.bundles.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-canvas">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-storefront.icon name="cube" class="h-[1.125rem] w-[1.125rem]" /></span>
                        <span><span class="block text-sm font-semibold text-ink">Bundles</span><span class="block text-xs text-muted">Products that work well together</span></span>
                    </a>
                    @if (! empty($navCategories))
                        <div class="mx-3 my-2 border-t border-line"></div>
                        <p class="caption px-3 pb-1 pt-1">Categories</p>
                        @foreach ($navCategories as $category)
                            <a href="{{ $category['url'] }}" class="flex items-center justify-between rounded-xl px-3 py-2 text-sm text-ink-soft hover:bg-canvas hover:text-ink">
                                {{ $category['name'] }}
                                <x-storefront.icon name="chevron-right" class="h-4 w-4 text-muted-soft" />
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" @class([$navLink, 'bg-white text-ink shadow-soft ring-1 ring-line/70' => $link['active'], 'text-ink-soft hover:bg-white/70 hover:text-ink' => ! $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="ml-auto hidden items-center gap-2 md:flex">
            <form action="{{ route('storefront.products.index') }}" method="GET" role="search" class="relative hidden lg:block">
                <label for="header-search" class="sr-only">Search products</label>
                <x-storefront.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-soft" stroke="2" />
                <input id="header-search" type="search" name="q" value="{{ request()->routeIs('storefront.products.index') ? request('q') : '' }}" placeholder="Search products"
                    class="h-10 w-44 rounded-full border-0 bg-white pl-10 pr-4 text-sm text-ink shadow-soft ring-1 ring-line/70 transition-[width] duration-300 ease-soft placeholder:text-muted-soft focus:w-56 focus:ring-2 focus:ring-brand-300 xl:w-56 xl:focus:w-72">
            </form>
            <a href="{{ $customer ? route('storefront.account.library') : route('storefront.account.login') }}" class="{{ $navLink }} text-ink-soft hover:bg-white/70 hover:text-ink">
                <x-storefront.icon name="user" class="h-[1.125rem] w-[1.125rem]" />
                {{ $customer ? 'My library' : 'Sign in' }}
            </a>
            <a href="{{ route('storefront.products.index') }}" class="btn-accent h-10 min-h-0 rounded-full px-5">Explore products</a>
        </div>

        <button type="button" class="btn-icon ml-auto text-ink hover:bg-white md:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu">
            <span class="sr-only">Open menu</span>
            <x-storefront.icon name="menu" class="h-6 w-6" data-nav-open />
            <x-storefront.icon name="x" class="hidden h-6 w-6" data-nav-close />
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-line/70 bg-canvas md:hidden" data-nav-menu>
        <div class="container-page space-y-1 pb-6 pt-4">
            <form action="{{ route('storefront.products.index') }}" method="GET" role="search" class="search-pill mb-4">
                <label for="mobile-search" class="sr-only">Search products</label>
                <x-storefront.icon name="search" class="h-4 w-4 shrink-0 text-muted-soft" stroke="2" />
                <input id="mobile-search" type="search" name="q" placeholder="Search products">
                <button type="submit">Search</button>
            </form>
            <a href="{{ route('storefront.products.index') }}" class="flex min-h-[3rem] items-center justify-between rounded-xl px-3 text-base font-medium text-ink hover:bg-white">All products <x-storefront.icon name="chevron-right" class="h-4 w-4 text-muted-soft" /></a>
            @foreach ($navCategories as $category)
                <a href="{{ $category['url'] }}" class="flex min-h-[2.75rem] items-center rounded-xl px-3 pl-6 text-[15px] text-ink-soft hover:bg-white">{{ $category['name'] }}</a>
            @endforeach
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="flex min-h-[3rem] items-center justify-between rounded-xl px-3 text-base font-medium text-ink hover:bg-white">{{ $link['label'] }} <x-storefront.icon name="chevron-right" class="h-4 w-4 text-muted-soft" /></a>
            @endforeach
            <div class="grid grid-cols-2 gap-3 pt-4">
                <a href="{{ $customer ? route('storefront.account.library') : route('storefront.account.login') }}" class="btn-secondary">{{ $customer ? 'My library' : 'Sign in' }}</a>
                <a href="{{ route('storefront.products.index') }}" class="btn-accent">Explore</a>
            </div>
        </div>
    </div>
</header>
