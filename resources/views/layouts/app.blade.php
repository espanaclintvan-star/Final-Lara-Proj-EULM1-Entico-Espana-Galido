
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Café Ethereal')</title>

    <meta name="description" content="Café Ethereal - A little escape in every cup.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Shared Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Individual Page Styles -->
    @stack('styles')
</head>

<body>

    <!-- Navigation Bar -->
    <header class="site-header">
        <nav class="navbar">

            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="brand-logo">
                Café <span>Ethereal.</span>
            </a>

            <!-- Navigation Links -->
            <div class="nav-links">

                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/contact') }}">Contact</a>

                <!-- Profile Icon Dropdown -->
                <details class="profile-dropdown">

                    <summary class="profile-icon-button" aria-label="Account menu" title="Account">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="23"
                            height="23"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
                        </svg>
                    </summary>

                    <div class="profile-menu">

                        @guest
                            <a href="{{ route('login') }}">
                                Login
                            </a>
                        @endguest

                        @auth
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit">
                                    Logout
                                </button>
                            </form>
                        @endauth

                    </div>

                </details>

            </div>

        </nav>
    </header>

    <!-- Main Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-content">

            <h2>Café Ethereal</h2>

            <p>A little escape in every cup.</p>

            <div class="footer-members">
                <p>Developed by:</p>
                <span>Entico</span>
                <span>Espana</span>
                <span>Galido</span>
            </div>

            <p class="copyright">
                &copy; {{ date('Y') }} Café Ethereal.
                All Rights Reserved.
            </p>

        </div>
    </footer>

    <!-- Individual Page Scripts -->
    @stack('scripts')

</body>
</html>
