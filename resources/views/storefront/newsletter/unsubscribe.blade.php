@extends('storefront.layouts.app', ['private' => true])

@section('content')
    <div class="container-page max-w-xl py-20 text-center">
        <h1 class="text-3xl font-semibold tracking-tight">Unsubscribe from the newsletter?</h1>
        <p class="mt-4 text-zinc-600">{{ $subscriber->email }} will stop receiving product updates. Purchase and support emails are not affected.</p>
        <form method="POST" action="{{ route('storefront.newsletter.unsubscribe.confirm', $subscriber->token) }}" class="mt-8">
            @csrf
            <button class="btn-primary">Unsubscribe</button>
        </form>
    </div>
@endsection
