@extends('storefront.layouts.app', ['private' => true])

@section('content')
    <div class="container-page max-w-xl py-20 text-center">
        <h1 class="text-3xl font-semibold tracking-tight">{{ $heading }}</h1>
        <p class="mt-4 text-zinc-600">{{ $body }}</p>
        <a href="{{ route('storefront.home') }}" class="btn-secondary mt-8">Back to the homepage</a>
    </div>
@endsection
