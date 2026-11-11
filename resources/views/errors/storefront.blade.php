<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#f7f4ef">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('img/logo.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600|fraunces:500&display=swap">
    @vite(['resources/css/storefront.css'])
</head>
<body class="flex min-h-full items-center justify-center px-5">
    <main class="w-full max-w-lg py-20">
        <a href="{{ url('/') }}" class="mx-auto flex w-max items-center gap-2.5 rounded-lg">
            <img src="{{ asset('img/logo.svg') }}" alt="" class="h-9 w-9 rounded-[0.65rem]" width="36" height="36">
            <span class="text-lg font-semibold tracking-tight text-ink">{{ config('app.name') }}</span>
        </a>
        <div class="surface mt-10 p-8 text-center sm:p-10">
            <p class="font-display text-5xl font-medium text-brand-600">@yield('code')</p>
            <h1 class="display mt-4 text-3xl leading-tight">@yield('heading')</h1>
            <p class="mt-3 text-[15.5px] leading-7 text-muted">@yield('message')</p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ url('/') }}" class="btn-accent">Go to the homepage</a>
                <a href="{{ url('/products') }}" class="btn-secondary">Browse products</a>
            </div>
        </div>
        <p class="mt-6 text-center text-sm text-muted">Need help? <a href="{{ url('/contact') }}" class="link">Contact us</a></p>
    </main>
</body>
</html>
