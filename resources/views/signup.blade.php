@extends('layouts.app')

@section('title', 'Sign Up | Café Ethereal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
@endpush

@section('content')

<section class="login-section">

    <div class="login-container">

        <header class="login-header">
            <span class="login-eyebrow">Join our community</span>
            <h1>Create Your Account</h1>
            <p class="login-description">
                Join Café Ethereal and be part of our cozy coffee community.
            </p>
        </header>

        <form id="signupForm" class="login-form" novalidate>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    autocomplete="name"
                >
                <small id="nameError" class="error-message"></small>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    autocomplete="email"
                >
                <small id="emailError" class="error-message"></small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    autocomplete="new-password"
                >
                <small id="passwordError" class="error-message"></small>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input
                    type="password"
                    id="confirmPassword"
                    name="confirmPassword"
                    placeholder="Confirm your password"
                    autocomplete="new-password"
                >
                <small id="confirmPasswordError" class="error-message"></small>
            </div>

            <button type="submit" class="login-button">Create Account</button>

            <p id="signupMessage" class="success-message"></p>

        </form>

        <div class="signup-link">
            <p>Already have an account?</p>
            <a href="{{ route('login') }}" class="signup-button">Log In</a>
        </div>

    </div>

</section>

@endsection

@push('scripts')
    <script src="{{ asset('js/signup.js') }}" defer></script>
@endpush