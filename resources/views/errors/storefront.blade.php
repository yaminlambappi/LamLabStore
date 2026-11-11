<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('img/logo.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap">
    @vite(['resources/css/storefront.css'])
</head>
<body class="flex min-h-full items-center justify-center bg-zinc-50 px-6">
    <main class="w-full max-w-lg py-24 text-center">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
            <img src="{{ asset('img/logo.svg') }}" alt="" class="h-9 w-9 rounded-lg" width="36" height="36">
            <span class="text-lg font-semibold tracking-tight text-ink">{{ config('app.name') }}</span>
        </a>
        <p class="mt-12 text-sm font-semibold text-brand-700">@yield('code')</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">@yield('heading')</h1>
        <p class="mt-4 text-zinc-600">@yield('message')</p>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/') }}" class="btn-primary">Go to the homepage</a>
            <a href="{{ url('/products') }}" class="btn-secondary">Browse products</a>
        </div>
        <p class="mt-8 text-sm text-zinc-500">Need help? <a href="{{ url('/contact') }}" class="link">Contact us</a></p>
    </main>
</body>
</html>
