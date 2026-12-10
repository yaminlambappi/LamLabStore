<footer class="studio-footer signal-footer mt-auto" data-palette="ink">
    <div class="container-page">
        <div class="signal-footer-top">
            <a href="{{ route('storefront.home') }}" class="wordmark"><img src="{{ $logoUrl }}" alt="" width="32" height="32">{{ $store->brand_name }}</a>
            <x-storefront.signature :text="$store->brand_name" :caption="false" />
            <a class="text-link" href="{{ route('storefront.contact') }}">{{ $studioCopy['footer_invitation'] }} ↗</a>
        </div>
        <div class="signal-footer-base">
            <span>&copy; {{ date('Y') }} {{ $store->brand_name }}</span>
            <nav aria-label="Footer">
                <a href="{{ route('storefront.offers.index') }}">Offers</a>
                @if (in_array('how-we-work', $publishedPages, true))<a href="{{ url('/how-we-work') }}">How we work</a>@endif
                <a href="{{ route('storefront.faq') }}">FAQ</a>
                @if(in_array('support', $publishedPages,true))<a href="{{ url('/support') }}">Support</a>@endif
                @if($navHasPosts)<a href="{{ route('storefront.blog.index') }}">Insights</a>@endif
                @if(!empty($footerPages['legal']))
                    <details><summary>Legal</summary><ul>@foreach($footerPages['legal'] as $item)<li><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></li>@endforeach</ul></details>
                @endif
                @if($integrations->newsletter_enabled)
                    <details id="newsletter" @if(session('newsletter_status') || $errors->has('email') && old('source') === 'footer') open @endif><summary>Studio notes</summary>
                        @include('storefront.partials.newsletter-form',['source'=>'footer','compact'=>true,'hideHeading'=>true])
                    </details>
                @endif
            </nav>
        </div>
    </div>
</footer>
