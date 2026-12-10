@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'offers')

@section('content')
    <x-storefront.catalog-hero eyebrow="Software & AI Studio" title="Launch offers.">
        {{ $studioCopy['offers_intro'] }}
        <x-slot:actions>
            <a href="#offers" class="catalog-button">Explore packages <span aria-hidden="true">↓</span></a>
            <a class="catalog-link" href="{{ route('storefront.services.index') }}">Custom services ↗</a>
        </x-slot:actions>
    </x-storefront.catalog-hero>
    @include('storefront.partials.offer-lanes', ['catalog' => true])
@endsection
