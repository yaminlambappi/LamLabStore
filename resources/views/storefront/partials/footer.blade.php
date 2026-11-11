@php
    $socialLabels = \App\Http\Requests\Admin\StoreSettingsRequest::SOCIAL_NETWORKS;
    $columns = [
        'Products' => array_merge(
            [['title' => 'All products', 'url' => route('storefront.products.index')], ['title' => 'Bundles', 'url' => route('storefront.bundles.index')]],
            array_map(fn ($c) => ['title' => $c['name'], 'url' => $c['url']], array_slice($navCategories, 0, 4)),
        ),
        'Company' => array_merge(
            $footerPages['company'] ?? [],
            $navHasPosts ? [['title' => 'Resources', 'url' => route('storefront.blog.index')]] : [],
            [['title' => 'Contact', 'url' => route('storefront.contact')]],
        ),
        'Support' => array_merge(
            $footerPages['support'] ?? [],
            [['title' => 'FAQ', 'url' => route('storefront.faq')], ['title' => 'Your library', 'url' => route('storefront.account.login')]],
        ),
        'Legal' => $footerPages['legal'] ?? [],
    ];
@endphp
<footer class="mt-auto border-t border-line/80 bg-canvas-deep/50">
    <div class="container-page py-14 sm:py-16">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <a href="{{ route('storefront.home') }}" class="inline-flex items-center gap-2.5 rounded-lg">
                    <img src="{{ $logoUrl }}" alt="" class="h-8 w-8 rounded-[0.6rem]" width="32" height="32" loading="lazy">
                    <span class="text-[17px] font-semibold tracking-tight text-ink">{{ $store->brand_name }}</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-6 text-muted">{{ $store->footer_text }}</p>

                @if ($integrations->newsletter_enabled)
                    <div class="mt-8 max-w-md" id="newsletter">
                        @include('storefront.partials.newsletter-form', ['source' => 'footer', 'compact' => true])
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-x-6 gap-y-10 sm:grid-cols-4 lg:col-span-7">
                @foreach ($columns as $heading => $items)
                    @continue(empty($items))
                    <div>
                        <h2 class="text-sm font-semibold text-ink">{{ $heading }}</h2>
                        <ul class="mt-4 space-y-3 text-sm">
                            @foreach ($items as $item)
                                <li><a href="{{ $item['url'] }}" class="text-muted transition-colors hover:text-ink">{{ $item['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-line pt-6 text-sm text-muted sm:flex-row sm:items-center sm:justify-between">
            <p class="flex flex-wrap items-center gap-x-2 gap-y-1">
                <span>&copy; {{ date('Y') }} {{ $store->brand_name }}</span>
                <span class="text-line-strong" aria-hidden="true">·</span>
                <span class="inline-flex items-center gap-1.5"><x-storefront.icon name="lock" class="h-3.5 w-3.5" /> Secure checkout by Gumroad</span>
            </p>
            @if (! empty($store->social_links))
                <ul class="flex flex-wrap gap-x-5 gap-y-2">
                    @foreach ($store->social_links as $network => $url)
                        <li><a href="{{ $url }}" class="transition-colors hover:text-ink" rel="me noopener" target="_blank">{{ $socialLabels[$network] ?? ucfirst($network) }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
