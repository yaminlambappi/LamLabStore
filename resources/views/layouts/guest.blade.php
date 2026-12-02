<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('img/logo.svg') }}" type="image/svg+xml">
    @vite(['resources/css/storefront.css', 'resources/css/culture.css', 'resources/js/storefront.js'])
</head>
<body>
    <header class="container-page access-header"><a class="wordmark" href="{{ url('/') }}"><img src="{{ asset('img/logo.svg') }}" alt="" width="36" height="36">{{ config('app.name') }}</a><span class="register-scale" aria-hidden="true"></span></header>
    <main class="container-page access-layout">
        <x-storefront.line-print mode="routing" :seed="request()->route()->getName()" dark />
        <div class="access-form">
            <p class="eyebrow">Studio administration</p>
            @yield('content')
        </div>
    </main>
</body>
</html>
