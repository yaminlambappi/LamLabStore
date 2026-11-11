@extends('layouts.base')

@section('title', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['label' => 'Total Users', 'value' => $stats['total_users'], 'class' => 'bg-primary'],
            ['label' => 'Active Users', 'value' => $stats['active_users'], 'class' => 'bg-success'],
        ];

        if ($is_admin_user) {
            $cards[] = ['label' => 'Inactive Users', 'value' => $stats['inactive_users'], 'class' => 'bg-warning'];
            $cards[] = ['label' => 'Active Roles', 'value' => $stats['roles'], 'class' => 'bg-info'];
        }
    @endphp

    <div class="container-fluid">
        <div class="row g-5 gx-xl-10 mb-5 mb-xl-10">
            @foreach ($cards as $card)
                <div class="col-xl-3">
                    <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-xl-100 {{ $card['class'] }}"
                        style="background-image:url({{ asset('theme/media/svg/shapes/wave-bg-red.svg') }})">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="fs-2hx text-white fw-bold me-6">{{ number_format($card['value']) }}</span>
                            </div>
                            <p class="fs-3 fw-bold text-white py-2">{{ $card['label'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
