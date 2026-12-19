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

        {{-- Display Laravel validation errors --}}
        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Registration Form --}}
        <form
            id="signupForm"
            class="login-form"
            action="{{ route('signup.store') }}"
            method="POST"
            novalidate
        >
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                >

                <small class="error-message"></small>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                >

                <small class="error-message"></small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password"
                        aria-label="Show password"
                    >
                        Show
                    </button>
                </div>

                <small class="error-message"></small>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="confirmPassword"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="confirmPassword"
                        aria-label="Show password"
                    >
                        Show
                    </button>
                </div>

                <small class="error-message"></small>
            </div>

            <button type="submit" class="login-button">
                Create Account
            </button>

            <p id="signupMessage" class="success-message"></p>

        </form>

        <div class="signup-link">
            <p>Already have an account?</p>

            <a href="{{ route('login') }}" class="signup-button">
                Log In
            </a>
        </div>

    </div>

</section>

@endsection

@push('scripts')
<script>
    // Show / Hide password toggles
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.dataset.target);

            if (!input) {
                return;
            }

            var showing = input.type === 'text';

            input.type = showing ? 'password' : 'text';
            button.textContent = showing ? 'Show' : 'Hide';
            button.setAttribute(
                'aria-label',
                showing ? 'Show password' : 'Hide password'
            );
        });
    });
</script>
@endpush