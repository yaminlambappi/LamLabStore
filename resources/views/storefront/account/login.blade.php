@extends('storefront.layouts.app', ['private' => true])

@section('content')
    <div class="container-page max-w-md py-16 sm:py-24">
        <h1 class="text-3xl font-semibold tracking-tight">Your library</h1>
        <p class="mt-3 text-zinc-600">Enter the email address you used at checkout and we'll send you a secure, one-time sign-in link. No password needed.</p>

        @if (session('status'))
            <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('storefront.account.send-link') }}" class="mt-8 space-y-4">
            @csrf
            <div>
                <label for="email" class="label">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="input py-3" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')<p id="email-error" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary btn-lg w-full">Email me a sign-in link</button>
        </form>

        <div class="mt-10 rounded-2xl border border-zinc-200 p-5 text-sm text-zinc-600">
            <p class="font-medium text-ink">Bought something just now?</p>
            <p class="mt-1">Your Gumroad receipt email always includes your download link. Your LamLab library becomes available as soon as Gumroad confirms the payment, usually within a minute.</p>
        </div>
    </div>
@endsection
