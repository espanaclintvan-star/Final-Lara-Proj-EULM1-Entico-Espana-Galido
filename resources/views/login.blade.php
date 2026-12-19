@extends('layouts.app')

@section('title', 'Login | Café Ethereal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush

@section('content')

<section class="login-section">

    <div class="login-container">

        {{-- LEFT: PHOTO --}}
        <div class="login-visual">

            {{-- Logo (top left) --}}
            <svg class="login-logo" viewBox="0 0 130 130" aria-label="Café Ethereal">
                <path class="logo-blob"
                      d="M64 8c15-4 28 3 36 11 11 2 21 11 21 26 6 11 3 26-3 36-3 14-13 24-27 28-11 8-27 9-39 3-14 2-27-7-33-19C8 83 3 66 10 54 8 39 19 24 34 21 42 13 52 9 64 8z"/>
                <circle class="logo-ring" cx="65" cy="65" r="40"/>
                <text class="logo-top" x="65" y="62" text-anchor="middle">café</text>
                <text class="logo-bottom" x="65" y="82" text-anchor="middle">ETHEREAL</text>
            </svg>

            {{-- Photo in a rounded organic frame --}}
            <div class="photo-frame">
                <img
                    class="login-photo"
                    src="{{ asset('images/login-cafe.jpg') }}"
                    alt="Coffee shop"
                    loading="lazy"
                >
            </div>

        </div>

        {{-- RIGHT: LOGIN FORM --}}
        <div class="login-panel">

            <div class="login-content">

                <header class="login-header">
                    <h1>Café Ethereal</h1>
                    <p class="login-description">
                        A warm cup, a cozy moment, and a place just for you.
                        Sign in, and enjoy treats that await you!
                    </p>
                </header>

                {{-- Display Laravel errors --}}
                @if ($errors->any())
                    <div class="error-message">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- LOGIN FORM --}}
                <form
                    id="loginForm"
                    class="login-form"
                    action="{{ route('login.store') }}"
                    method="POST"
                    novalidate
                >
                    @csrf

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
                        <small id="emailError" class="error-message"></small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                class="toggle-password"
                                aria-label="Show password"
                            >
                                Show
                            </button>
                        </div>

                        <small id="passwordError" class="error-message"></small>
                    </div>

                    <button type="submit" class="login-button">
                        Log In
                    </button>

                    <p id="loginMessage" class="success-message"></p>
                </form>

                <div class="signup-link">
                    <p>Don't have an account?</p>
                    <a href="{{ route('signup') }}" class="signup-button">
                        Create an Account
                    </a>
                </div>

            </div>

        </div>

    </div>

</section>

@endsection

@push('scripts')
<script>
    // Show / Hide password.
    // Capture phase + stopImmediatePropagation so it still works
    // even if another script also listens on this button.
    document.addEventListener('click', function (event) {
        var button = event.target.closest('#togglePassword');

        if (!button) {
            return;
        }

        event.stopImmediatePropagation();

        var input = document.getElementById('password');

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
    }, true);
</script>
@endpush