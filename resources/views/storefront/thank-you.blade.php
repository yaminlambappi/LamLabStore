@extends('storefront.layouts.app')

@section('content')
    <div class="container-page max-w-2xl py-20 text-center">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-700">
            <svg class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.58l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
        </div>
        <h1 class="mt-6 text-3xl font-semibold tracking-tight">Thank you for your purchase</h1>
        <p class="mt-4 text-lg text-zinc-600">Gumroad emails your receipt and download access as soon as payment completes. Once Gumroad confirms the payment to us, we'll email you a link to your LamLab library.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('storefront.account.login') }}" class="btn-primary">Open my library</a>
            <a href="{{ route('storefront.products.index') }}" class="btn-secondary">Continue browsing</a>
        </div>
        <p class="mt-8 text-sm text-zinc-500">Didn't receive an email within a few minutes? Check your spam folder or <a href="{{ route('storefront.contact', ['type' => 'support']) }}" class="link">contact support</a>.</p>
    </div>
@endsection
