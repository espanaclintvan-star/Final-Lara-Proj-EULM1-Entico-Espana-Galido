
@extends('layouts.app')

@section('title', 'Login | Café Ethereal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush

@section('content')

{{-- Shared SVG symbols --}}
<svg width="0" height="0" style="position:absolute"
     aria-hidden="true" focusable="false">
    <defs>
        <symbol id="ce-bean" viewBox="0 0 40 56">
            <ellipse cx="20" cy="28" rx="15" ry="23"
                     fill="none" stroke="currentColor" stroke-width="1.6"/>
            <path d="M20 6c-9 10 9 16 0 22s9 14 0 22"
                  fill="none" stroke="currentColor"
                  stroke-width="1.6" stroke-linecap="round"/>
        </symbol>

        <symbol id="ce-leaf" viewBox="0 0 60 30">
            <path d="M2 15C16 0 44 0 58 15 44 30 16 30 2 15z"
                  fill="none" stroke="currentColor"
                  stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M4 15h50" fill="none"
                  stroke="currentColor" stroke-width="1.2"
                  stroke-linecap="round"/>
        </symbol>
    </defs>
</svg>

<section class="login-section">

    {{-- Background decorations --}}
    <div class="login-backdrop" aria-hidden="true">

        <div class="backdrop-left">
            <svg class="backdrop-doodles sway-slow"
                 viewBox="0 0 600 800"
                 preserveAspectRatio="xMidYMid slice">

                <g class="doodle-stroke">
                    <use href="#ce-bean" x="40" y="40" width="70" height="98"/>
                    <use href="#ce-bean" x="150" y="10" width="90" height="126"/>
                    <use href="#ce-bean" x="260" y="70" width="60" height="84"/>
                    <use href="#ce-bean" x="360" y="20" width="80" height="112"/>
                    <use href="#ce-leaf" x="420" y="180" width="110" height="55"/>
                    <use href="#ce-bean" x="30" y="560" width="90" height="126"/>
                    <use href="#ce-bean" x="140" y="650" width="70" height="98"/>
                    <use href="#ce-leaf" x="60" y="470" width="120" height="60"/>
                </g>
            </svg>
        </div>

        <div class="backdrop-right">
            <svg class="backdrop-doodles sway-slow"
                 viewBox="0 0 600 800"
                 preserveAspectRatio="xMidYMid slice">

                <g class="doodle-stroke-soft">
                    <use href="#ce-leaf" x="330" y="30" width="140" height="70"/>
                    <use href="#ce-leaf" x="440" y="90" width="110" height="55"/>
                    <use href="#ce-bean" x="500" y="20" width="60" height="84"/>
                    <use href="#ce-bean" x="420" y="640" width="70" height="98"/>
                </g>
            </svg>
        </div>

    </div>

    <div class="login-container">

        {{-- LEFT VISUAL COLUMN --}}
        <div class="login-visual" aria-hidden="true">

            <svg class="login-badge" viewBox="0 0 130 130">
                <path class="badge-blob"
                      d="M64 8c15-4 28 3 36 11 11 2 21 11 21 26 6 11 3 26-3 36-3 14-13 24-27 28-11 8-27 9-39 3-14 2-27-7-33-19C8 83 3 66 10 54 8 39 19 24 34 21 42 13 52 9 64 8z"/>

                <circle class="badge-ring" cx="65" cy="65" r="40"/>

                <text class="badge-text-top" x="65" y="58"
                      text-anchor="middle">café</text>

                <text class="badge-text-bottom" x="65" y="80"
                      text-anchor="middle">ETHEREAL</text>
            </svg>

            <svg class="botanical botanical-branch sway"
                 viewBox="0 0 220 380">

                <g class="botanical-stroke">
                    <path d="M30 370C40 300 70 240 120 190S190 90 200 20"
                          fill="none" stroke-width="1.8"
                          stroke-linecap="round"/>

                    <use href="#ce-leaf" x="120" y="20" width="70" height="35"/>
                    <use href="#ce-leaf" x="150" y="90" width="64" height="32"/>
                    <use href="#ce-leaf" x="70" y="130" width="70" height="35"/>
                    <use href="#ce-leaf" x="120" y="180" width="64" height="32"/>
                    <use href="#ce-leaf" x="30" y="230" width="66" height="33"/>
                </g>
            </svg>

            <svg class="botanical botanical-beans float"
                 viewBox="0 0 180 200">

                <g class="botanical-stroke">
                    <use href="#ce-bean" x="10" y="10" width="38" height="53"/>
                    <use href="#ce-bean" x="70" y="30" width="44" height="62"/>
                    <use href="#ce-bean" x="30" y="90" width="40" height="56"/>
                    <use href="#ce-bean" x="100" y="110" width="36" height="50"/>
                </g>
            </svg>

            <div class="arch-frame">
                <div class="arch-photo-wrap">
                    <img
                        class="arch-photo"
                        src="{{ asset('images/login-cafe.jpg') }}"
                        alt="Coffee shop"
                        loading="lazy"
                    >
                </div>
            </div>

        </div>

        {{-- RIGHT LOGIN COLUMN --}}
        <div class="login-panel">

            <div class="login-content">

                <header class="login-header anim" style="--i:1">

                    <h1>Café Ethereal</h1>

                    <p class="login-description">
                        A warm cup, a cozy moment, and a place just for you.
                        Sign in, and enjoy treats that awaits you!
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

                    <div class="form-group anim" style="--i:2">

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

                        <small id="emailError"
                               class="error-message"></small>

                    </div>

                    <div class="form-group anim" style="--i:3">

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
                            >
                                Show
                            </button>

                        </div>

                        <small id="passwordError"
                               class="error-message"></small>

                    </div>

                    <button
                        type="submit"
                        class="login-button anim"
                        style="--i:4"
                    >
                        Log In
                    </button>

                    <p id="loginMessage" class="success-message"></p>

                </form>

                <div class="signup-link anim" style="--i:5">

                    <p>Don't have an account?</p>

                    <a href="{{ route('signup') }}"
                       class="signup-button">
                        Create an Account
                    </a>

                </div>

            </div>

            {{-- Decorative wave --}}
            <svg class="login-wave"
                 viewBox="0 0 520 200"
                 preserveAspectRatio="none"
                 aria-hidden="true">

                <path class="wave-main"
                      d="M0 190C80 190 120 90 220 110S360 190 430 120 500 40 520 30"/>

                <path class="wave-soft"
                      d="M60 200C140 200 190 130 270 145S390 200 450 150 510 90 520 80"/>

            </svg>

        </div>

    </div>

</section>

@endsection
