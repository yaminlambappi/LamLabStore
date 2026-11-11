@extends('layouts.guest')

@section('title', 'Confirm Password')

@section('content')
    <form class="form w-100" action="{{ route('password.confirm') }}" method="POST">
        @csrf
        <div class="text-center mb-10">
            <h1 class="text-gray-900 fw-bolder mb-3">Confirm Password</h1>
            <div class="text-gray-500 fw-semibold fs-6">This is a secure area. Please confirm your password to continue.</div>
        </div>

        <x-alert />

        <div class="fv-row mb-8">
            <input type="password" placeholder="Password" name="password" autocomplete="current-password"
                class="form-control bg-transparent" required autofocus />
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Confirm</button>
        </div>
    </form>
@endsection
