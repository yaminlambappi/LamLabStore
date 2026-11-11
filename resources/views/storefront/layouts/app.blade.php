<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f7f4ef">
    @include('storefront.partials.seo', ['seo' => $seo ?? \App\Support\Seo::make()])
    <link rel="icon" href="{{ asset('img/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700|fraunces:500,600&display=swap">
    @vite(['resources/css/storefront.css', 'resources/js/storefront.js'])
    @unless ($private ?? false)
        @include('storefront.partials.analytics')
    @endunless
    @stack('head')
</head>
<body class="flex min-h-full flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:shadow-card">Skip to content</a>

    @include('storefront.partials.announcement')
    @include('storefront.partials.header')

    <main id="main" class="flex-1">
        @if (session('error'))
            <div class="container-page pt-6">
                <div class="notice-error" role="alert"><x-storefront.icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('storefront.partials.footer')
</body>
</html>
