@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-top">
    <div class="app-icon"><i class="bi bi-cart3"></i></div>
    <h2>Welcome Back!</h2>
    <p>Login to your GroceryApp account</p>
</div>

<div class="auth-body">
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email"
                   required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   id="password" name="password"
                   placeholder="Enter your password"
                   required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="form-check mb-0">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label text-muted small" for="remember">Remember me</label>
            </div>
        </div>

        <button type="submit" class="btn-green">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Don't have an account? <a href="{{ route('register') }}" class="link-green">Sign Up</a>
    </p>
</div>
@endsection
