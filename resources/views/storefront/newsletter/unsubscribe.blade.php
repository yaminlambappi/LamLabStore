@extends('storefront.layouts.app', ['private' => true])

@section('content')
    <x-storefront.status-card heading="Unsubscribe from the newsletter?" icon="mail" tone="muted"
        :body="$subscriber->email . ' will stop receiving product updates. Purchase and support emails are not affected.'">
        <form method="POST" action="{{ route('storefront.newsletter.unsubscribe.confirm', $subscriber->token) }}" class="mt-8" data-loading-form>
            @csrf
            <button class="btn-primary" data-loading-text="Unsubscribing…">Unsubscribe</button>
        </form>
    </x-storefront.status-card>
@endsection
