@extends('layouts.base')

@section('title', 'Dashboard')

@php
    $breadcrumb = [['title' => 'Dashboard']];
@endphp

@section('content')
    <div class="row g-5 mb-5">
        @foreach ([
            ['label' => 'Published services', 'value' => $stats['services'], 'url' => route('services.index')],
            ['label' => 'Published projects', 'value' => $stats['projects'], 'url' => route('portfolio-projects.index')],
            ['label' => 'New project leads', 'value' => $stats['new_leads'], 'url' => route('project-leads.index', ['status' => 'new'])],
            ['label' => 'New enquiries', 'value' => $stats['new_enquiries'], 'url' => route('enquiries.index', ['status' => 'new'])],
        ] as $card)
            <div class="col-sm-6 col-xl-3">
                <a href="{{ $card['url'] }}" class="card studio-metric h-100 text-decoration-none">
                    <div class="card-body py-5">
                        <div class="text-muted fw-semibold fs-7 mb-2">{{ $card['label'] }}</div>
                        <div class="metric-value">{{ number_format($card['value']) }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Recent project leads</h3></div>
        <div class="card-body pt-2 table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr class="text-muted fw-semibold"><th>Name</th><th>Service</th><th>Status</th><th>Received</th></tr></thead>
                <tbody>
                    @forelse ($recentLeads as $lead)
                        <tr>
                            <td><a href="{{ route('project-leads.show', $lead) }}" class="fw-bold text-gray-900">{{ $lead->name }}</a><div class="text-muted fs-7">{{ $lead->email }}</div></td>
                            <td>{{ $lead->service_name ?: '—' }}</td>
                            <td>{!! $lead->statusBadge() !!}</td>
                            <td>{{ $lead->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">No project leads yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
