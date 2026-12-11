<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Angkon Shop'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="@yield('body_class')">
    @if (!View::hasSection('hide_navbar'))
        @if (!View::hasSection('distraction_free'))
            <div class="top-strip">
                <div class="container top-strip-inner">
                    <span>Official <strong>{{ config('app.name', 'Angkon Shop') }}</strong> &middot; Direct from Store Owner</span>
                    <div class="top-strip-links">
                        <a href="{{ route('monitor.index') }}">MySQL Monitor</a>
                        <a href="{{ route('admin.preview') }}">Owner Admin</a>
                    </div>
                </div>
            </div>
        @endif

        <header class="navbar">
            <div class="container navbar-inner">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark">A</span>
                    <span>{{ config('app.name', 'Angkon Shop') }}</span>
                </a>

                <form action="{{ route('shop') }}" method="GET" class="nav-search" role="search">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search products..."
                        aria-label="Search products"
                    >
                    <button type="submit">Search</button>
                </form>

                <div class="nav-actions">
                    <nav id="nav-links" class="nav-links-wrap">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                        <a href="{{ route('shop') }}" class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}">Shop</a>
                        @if (!View::hasSection('distraction_free'))
                            <a href="{{ route('auth.preview') }}" class="nav-link {{ request()->routeIs('auth.preview') ? 'active' : '' }}">Account</a>
                        @endif
                    </nav>

                    <button type="button" class="cart-btn" data-open-cart>
                        <span>&#128722; Cart</span>
                        <span id="cart-count" class="cart-count">0</span>
                    </button>

                    <button type="button" id="menu-toggle" class="menu-toggle" aria-label="Toggle Menu">&#9776;</button>
                </div>
            </div>

            @isset($navCategories)
                @if ($navCategories->isNotEmpty())
                    <div class="cat-bar">
                        <div class="container cat-bar-inner">
                            <a href="{{ route('shop') }}" class="cat-pill {{ request()->routeIs('shop') && !request('category') ? 'active' : '' }}">All Products</a>
                            @foreach ($navCategories as $cat)
                                <a
                                    href="{{ route('shop', ['category' => $cat->slug]) }}"
                                    class="cat-pill {{ request('category') === $cat->slug ? 'active' : '' }}"
                                >
                                    {{ $cat->icon }} {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endisset
        </header>
    @endif

    <main class="@yield('main_class', 'main-content')">
        @yield('content')
    </main>

    @if (!View::hasSection('distraction_free'))
        <section class="trust-band">
            <div class="container trust-grid">
                <div class="trust-item">
                    <strong>100% Owner-Verified Products</strong>
                    <span>Every item is stocked, priced, and shipped directly by Angkon Shop—no third-party sellers.</span>
                </div>
                <div class="trust-item">
                    <strong>Secure Order Receipts</strong>
                    <span>Each order generates an unguessable UUID receipt link backed by MySQL transactions.</span>
                </div>
                <div class="trust-item">
                    <strong>Fast Local &amp; cPanel Ready</strong>
                    <span>Lightweight Blade + vanilla JS built for Laravel 13, MySQL, and Spaceship shared hosting.</span>
                </div>
            </div>
        </section>

        <footer class="footer">
            <div class="container footer-grid">
                <div>
                    <h4>{{ config('app.name', 'Angkon Shop') }}</h4>
                    <p style="margin:0; line-height:1.6;">
                        Single-merchant online store built with Laravel {{ app()->version() }} and MySQL.
                    </p>
                </div>
                <div>
                    <h4>Customer Links</h4>
                    <a href="{{ route('home') }}">Home Showcase</a>
                    <a href="{{ route('shop') }}">Open Distraction-Free Shop</a>
                    <a href="{{ route('auth.preview') }}">Customer Login / Register</a>
                    <a href="#" data-open-cart>Open Shopping Cart</a>
                </div>
                <div>
                    <h4>Owner &amp; Dev Tools</h4>
                    <a href="{{ route('admin.preview') }}">Owner Admin Panel (Preview)</a>
                    <a href="{{ route('monitor.index') }}">Live MySQL Monitor</a>
                </div>
            </div>
        </footer>
    @endif

    <!-- Slide-Over Cart Drawer -->
    <div id="cart-backdrop" class="drawer-backdrop"></div>
    <aside id="cart-drawer" class="drawer" aria-label="Shopping Cart">
        <div class="drawer-header">
            <h2 style="margin:0; font-size:1.05rem;">Your Shopping Cart</h2>
            <button type="button" class="btn btn-outline btn-sm" data-close-cart>Close</button>
        </div>
        <div id="cart-items" class="drawer-body"></div>
        <div class="drawer-footer">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.8rem;">
                <span style="color:var(--text-muted); font-weight:600;">Subtotal</span>
                <strong id="cart-total" style="font-size:1.2rem;">$0.00</strong>
            </div>
            <div class="notice" style="margin-bottom:0.8rem; font-size:0.8rem;">
                Cart saves in your browser right now. Real MySQL checkout &amp; UUID receipts connect in Phase 4.
            </div>
            <div style="display:flex; gap:0.5rem;">
                <button type="button" class="btn btn-outline" style="flex:1;" data-clear-cart>Clear</button>
                <a href="{{ route('shop') }}" class="btn btn-primary" style="flex:2;" data-close-cart>Continue Shopping</a>
            </div>
        </div>
    </aside>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
