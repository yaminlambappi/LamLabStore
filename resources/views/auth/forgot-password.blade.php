@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <form class="form w-100" action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="text-center mb-10">
            <h1 class="text-gray-900 fw-bolder mb-3">Forgot Password?</h1>
            <div class="text-gray-500 fw-semibold fs-6">Enter your email to receive a password reset link.</div>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <x-alert />

        <div class="fv-row mb-8">
            <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" autocomplete="off"
                class="form-control bg-transparent" required autofocus />
        </div>

        <div class="d-flex flex-wrap justify-content-center pb-lg-0">
            <button type="submit" class="btn btn-primary me-4">Send Reset Link</button>
            <a href="{{ route('login') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
@endsection
