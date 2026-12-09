@extends('storefront.layouts.app')

@section('content')
    <x-storefront.page-header title="Offers and prices" eyebrow="Studio services" narrow :seo="$seo">
        Compare packages, delivery times and prices in USD. Each booking starts with a written scope.
    </x-storefront.page-header>
    @include('storefront.partials.offer-lanes')
@endsection
