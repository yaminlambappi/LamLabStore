@if (app()->isProduction())
    @if ($integrations->plausible_domain)
        <script defer data-domain="{{ $integrations->plausible_domain }}" src="https://plausible.io/js/script.js"></script>
    @endif
    @if ($integrations->ga4_measurement_id)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $integrations->ga4_measurement_id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($integrations->ga4_measurement_id), { anonymize_ip: true });
        </script>
    @endif
@endif
