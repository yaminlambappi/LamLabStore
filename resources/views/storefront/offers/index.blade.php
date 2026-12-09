@extends('storefront.layouts.app')

@section('content')
    <x-storefront.page-header title="Offers and prices" eyebrow="Studio services" narrow>
        {{ $studioCopy['offers_intro'] }}
    </x-storefront.page-header>
    @include('storefront.partials.offer-lanes')
@endsection
