<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Café Ethereal')</title>

    <meta name="description" content="Café Ethereal - A little escape in every cup.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')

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
            color: white;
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

        .profile-dropdown {
            position: relative;
            display: inline-block;
            margin-left: 12px;
        }

        .profile-icon-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            cursor: pointer;
            list-style: none;
            color: var(--espresso, #49352E);
        }

        .profile-icon-button::-webkit-details-marker {
            display: none;
        }

        /* Logged-out profile icon is a plain link to the login page */
        a.profile-icon-button {
            text-decoration: none;
        }

        .profile-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 1000;
            min-width: 150px;
            padding: 8px;
            background: #FFFCF7;
            border: 1px solid rgba(73, 53, 46, 0.15);
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .profile-menu a,
        .profile-menu button {
            display: block;
            width: 100%;
            padding: 10px 12px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: var(--espresso, #49352E);
            text-align: left;
            text-decoration: none;
            font-family: inherit;
            font-size: 14px;
            cursor: pointer;
        }

        .profile-menu a:hover,
        .profile-menu button:hover {
            background: #F5EFE6;
        }

        @media (max-width: 600px) {
            .nav-cart-link {
                margin-left: 0;
                padding: 8px 10px;
                font-size: 11px;
            }

            .profile-dropdown {
                margin-left: 4px;
            }
        }
    </style>
</head>

<body>

    <header class="site-header">
        <nav class="navbar">

            <a href="{{ route('home') }}" class="brand-logo">
                Café <span>Ethereal.</span>
            </a>

            <div class="nav-links">

                <a href="{{ route('home') }}">Home</a>

                <a href="{{ route('product') }}">Product</a>

                <a href="{{ route('about') }}">About</a>

                <a href="{{ route('contact') }}">Contact</a>

                <!-- CART OPENS CHECKOUT -->
                <a
                    href="{{ route('checkout') }}"
                    class="nav-cart-link"
                    aria-label="View shopping cart"
                    title="View Cart"
                >
                    <span class="nav-cart-icon" aria-hidden="true">🛒</span>
                    <span class="nav-cart-count" id="cart-count">0</span>
                </a>

                <!-- PROFILE -->
                @guest
                    {{-- NOT LOGGED IN: profile icon goes straight to the login page --}}
                    <div class="profile-dropdown">
                        <a
                            href="{{ route('login') }}"
                            class="profile-icon-button"
                            aria-label="Log in"
                            title="Log in"
                        >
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
                        </a>
                    </div>
                @endguest

                @auth
                    {{-- LOGGED IN: profile icon opens the dropdown with Logout --}}
                    <details class="profile-dropdown">

                        <summary
                            class="profile-icon-button"
                            aria-label="Account menu"
                            title="Account"
                        >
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
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit">Logout</button>
                            </form>
                        </div>

                    </details>
                @endauth

            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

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

    <!-- CART COUNTER -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const cartCountElement =
                document.getElementById('cart-count');

            function updateNavigationCart() {

                if (!cartCountElement) return;

                let cart = [];

                try {
                    cart = JSON.parse(
                        localStorage.getItem('cafeEtherealCart') || '[]'
                    );

                    if (!Array.isArray(cart)) {
                        cart = [];
                    }

                } catch (error) {
                    cart = [];
                }

                const totalItems = cart.reduce(function (total, item) {
                    return total + Math.max(
                        0,
                        Number(item.quantity) || 0
                    );
                }, 0);

                cartCountElement.textContent = totalItems;
            }

            updateNavigationCart();

            window.addEventListener(
                'cartUpdated',
                updateNavigationCart
            );

            window.addEventListener(
                'storage',
                updateNavigationCart
            );

            window.addEventListener(
                'focus',
                updateNavigationCart
            );

            window.addEventListener(
                'pageshow',
                updateNavigationCart
            );

        });
    </script>

    @stack('scripts')

</body>
</html>