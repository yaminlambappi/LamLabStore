@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
    <form class="form w-100" action="{{ route('password.store') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="text-center mb-10">
            <h1 class="text-gray-900 fw-bolder mb-3">Set New Password</h1>
        </div>

        <x-alert />

        <div class="fv-row mb-8">
            <input type="email" placeholder="Email" name="email" value="{{ old('email', $request->email) }}"
                autocomplete="username" class="form-control bg-transparent" required autofocus />
        </div>
        <div class="fv-row mb-8">
            <input type="password" placeholder="New Password" name="password" autocomplete="new-password"
                class="form-control bg-transparent" required />
        </div>
        <div class="fv-row mb-8">
            <input type="password" placeholder="Confirm Password" name="password_confirmation" autocomplete="new-password"
                class="form-control bg-transparent" required />
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Reset Password</button>
        </div>
    </form>
@endsection
