@extends('storefront.layouts.app', ['private' => true])

@section('content')
    <div class="container-page max-w-md py-16 text-center sm:py-24">
        @if ($valid)
            <h1 class="text-3xl font-semibold tracking-tight">Sign in to your library</h1>
            <p class="mt-3 text-zinc-600">Continue as <strong class="text-ink">{{ $customer->email }}</strong>.</p>
            <form method="POST" action="{{ route('storefront.account.authenticate.submit', ['customer' => $customer->id, 'token' => $token]) }}" class="mt-8">
                @csrf
                <button type="submit" class="btn-primary btn-lg w-full">Continue to my library</button>
            </form>
        @else
            <h1 class="text-3xl font-semibold tracking-tight">This link has expired</h1>
            <p class="mt-3 text-zinc-600">Sign-in links work once and expire after a short time. Request a new one to continue.</p>
            <a href="{{ route('storefront.account.login') }}" class="btn-primary btn-lg mt-8 w-full">Request a new link</a>
        @endif
    </div>
@endsection
