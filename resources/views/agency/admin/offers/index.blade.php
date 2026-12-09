@extends('layouts.base')
@section('title', 'Offers')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-5"><h1>Offers</h1><a href="{{ route('offers.create') }}" class="btn btn-primary">Add offer</a></div>
    @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Offer</th><th>Packages</th><th>Order</th><th>Status</th></tr></thead>
        <tbody>@foreach ($offers as $item)
            <tr><td><a href="{{ route('offers.edit', $item) }}">{{ $item->title }}</a></td><td>{{ $item->tiers->count() }}</td><td>{{ $item->sort_order }}</td><td>{{ $item->is_published ? 'Published' : 'Draft' }}</td></tr>
        @endforeach</tbody>
    </table></div>
</div></div>
@endsection
