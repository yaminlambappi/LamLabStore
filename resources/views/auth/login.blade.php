@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <form class="form w-100" action="{{ route('login') }}" method="POST">
        @csrf
        <div class="text-center mb-11">
            <h1 class="text-gray-900 fw-bolder mb-3">Sign In</h1>
            <div class="text-gray-500 fw-semibold fs-6">Please login with your User ID & Password</div>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <x-alert />

        <div class="fv-row mb-8">
            <input type="text" placeholder="User ID" name="userid" value="{{ old('userid') }}" autocomplete="username"
                class="form-control bg-transparent" required autofocus />
        </div>
        <div class="fv-row mb-3">
            <input type="password" placeholder="Password" name="password" autocomplete="current-password"
                class="form-control bg-transparent" required />
        </div>

        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
            <label class="form-check form-check-custom form-check-solid form-check-sm">
                <input class="form-check-input" type="checkbox" name="remember" value="1" />
                <span class="form-check-label text-gray-700">Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="link-primary">Forgot Password?</a>
        </div>

        <div class="d-grid mb-10">
            <button type="submit" class="btn btn-primary">Sign In</button>
        </div>
    </form>
@endsection
