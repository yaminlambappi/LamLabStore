@php
    $socialLabels = \App\Http\Requests\Admin\StoreSettingsRequest::SOCIAL_NETWORKS;
    $columns = [
        'Company' => array_merge(
            [
                ['title' => 'Offers', 'url' => route('storefront.offers.index')],
                ['title' => 'Services', 'url' => route('storefront.services.index')],
                ['title' => 'Portfolio', 'url' => route('storefront.portfolio')],
                ['title' => 'Start a project', 'url' => route('storefront.inquiry')],
            ],
            $footerPages['company'] ?? [],
            $navHasPosts ? [['title' => 'Insights', 'url' => route('storefront.blog.index')]] : [],
            [['title' => 'Contact', 'url' => route('storefront.contact')]],
        ),
        'Support' => array_merge(
            $footerPages['support'] ?? [],
            [['title' => 'FAQ', 'url' => route('storefront.faq')]],
        ),
        'Legal' => $footerPages['legal'] ?? [],
    ];
@endphp
<footer class="studio-footer mt-auto" data-palette="ink">
    <div class="footer-mark" aria-hidden="true">
        <canvas class="footer-wordmark" data-contour="{{ $store->brand_name }}-footer" data-contour-text="{{ $store->brand_name }}" data-contour-levels="-0.9 -0.45 0 0.45 0.9" data-contour-period="120" data-contour-weight="0.9"></canvas>
    </div>
    <div class="container-page footer-grid">
        <div class="footer-statement">
            <a href="{{ route('storefront.home') }}" class="wordmark">
                <img src="{{ $logoUrl }}" alt="" width="28" height="28" loading="lazy">
                <span>{{ $store->brand_name }}</span>
            </a>
            <p>{{ $store->footer_text }}</p>
            @if ($integrations->newsletter_enabled)
                <div class="footer-newsletter" id="newsletter">
                    @include('storefront.partials.newsletter-form', ['source' => 'footer', 'compact' => true])
                </div>
            @endif
        </div>

        <div class="footer-columns">
            @foreach ($columns as $heading => $items)
                @continue(empty($items))
                <div>
                    <h2>{{ $heading }}</h2>
                    <ul>
                        @foreach ($items as $item)
                            <li><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
    <div class="container-page footer-base">
        <p>&copy; {{ date('Y') }} {{ $store->brand_name }}</p>
        <x-storefront.signature :text="$store->footer_text ?: $store->brand_name" class="footer-signature" />
        @if (! empty($store->social_links))
            <ul class="footer-social">
                @foreach ($store->social_links as $network => $url)
                    <li><a href="{{ $url }}" rel="me noopener" target="_blank">{{ $socialLabels[$network] ?? ucfirst($network) }}</a></li>
                @endforeach
            </ul>
        @endif
    </div>
</footer>
