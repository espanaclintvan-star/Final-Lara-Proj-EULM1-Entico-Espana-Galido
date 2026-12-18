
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

    <!-- Navigation Cart Styles -->
    <style>
        .nav-cart-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-left: 10px;
            padding: 9px 13px;
            border: 1px solid rgba(73, 53, 46, 0.2);
            border-radius: 30px;
            color: var(--espresso, #49352E);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .nav-cart-link:hover {
            background: var(--espresso, #49352E);
            color: #fff;
        }

        .nav-cart-icon {
            font-size: 18px;
            line-height: 1;
        }

        .nav-cart-count {
            min-width: 19px;
            height: 19px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            border-radius: 50%;
            background: #a66b3f;
            color: white;
            font-size: 10px;
            font-weight: 800;
        }

        .nav-cart-link:hover .nav-cart-count {
            background: white;
            color: var(--espresso, #49352E);
        }

        @media (max-width: 600px) {
            .nav-cart-link {
                margin-left: 0;
                padding: 8px 10px;
                font-size: 11px;
            }
        }
    </style>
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
                <a href="{{ url('/product') }}">Product</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/contact') }}">Contact</a>

<<<<<<< HEAD
                <!-- CART ICON: DIRECTLY OPENS CHECKOUT -->
                <a href="{{ url('/checkout') }}"
                   class="nav-cart-link"
                   aria-label="Open checkout and view shopping cart">

                    <span class="nav-cart-icon" aria-hidden="true">🛒</span>
                    <span class="nav-cart-count" id="cart-count">0</span>

                </a>
=======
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

>>>>>>> origin/main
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

    <!-- Navigation Cart Counter -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const cartCountElement = document.getElementById('cart-count');

            function updateNavigationCart() {

                if (!cartCountElement) return;

                let cart = [];

                try {
                    cart = JSON.parse(
                        localStorage.getItem('cafeEtherealCart')
                    ) || [];

                    if (!Array.isArray(cart)) {
                        cart = [];
                    }

                } catch (error) {
                    cart = [];
                }

                const totalItems = cart.reduce(function (total, item) {
                    return total + (Number(item.quantity) || 0);
                }, 0);

                cartCountElement.textContent = totalItems;
            }

            // Initial cart count
            updateNavigationCart();

            // Update when cart changes in the current page
            window.addEventListener('cartUpdated', updateNavigationCart);

            // Update when local storage changes in another tab
            window.addEventListener('storage', updateNavigationCart);

            // Keep the count updated when returning to the page
            window.addEventListener('focus', updateNavigationCart);

            window.addEventListener('pageshow', updateNavigationCart);

        });
    </script>

    <!-- Individual Page Scripts -->
    @stack('scripts')

</body>
</html>
