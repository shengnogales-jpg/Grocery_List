@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-top">
    <div class="app-icon"><i class="bi bi-cart3"></i></div>
    <h2>Create Account</h2>
    <p>Fill in the details below to register</p>
</div>

<div class="auth-body">
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text"
                   class="form-control @error('name') is-invalid @enderror"
                   id="name" name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter your full name"
                   required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email"
                   required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   id="password" name="password"
                   placeholder="Create a password"
                   required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password"
                   class="form-control"
                   id="password_confirmation" name="password_confirmation"
                   placeholder="Repeat your password"
                   required>
        </div>

        <button type="submit" class="btn-green">
            <i class="bi bi-person-plus me-1"></i> Register
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Already have an account? <a href="{{ route('login') }}" class="link-green">Login</a>
    </p>
</div>
@endsection
