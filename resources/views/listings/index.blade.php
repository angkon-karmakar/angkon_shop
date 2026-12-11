@extends('layouts.app')

@section('title', config('app.name', 'Angkon Shop') . ' — Official Storefront')
@section('hide_navbar', '1')
@section('main_class', 'landing-main')

@section('content')
    <!-- Left-Side 3-Dot Navigation Rail -->
    <nav class="dot-nav" aria-label="Page section navigation">
        <a href="#hero-section" class="dot-link active" data-dot-target="hero-section" aria-label="Storefront Hero">
            <span class="dot-circle"></span>
            <span class="dot-tooltip">01 &middot; Storefront</span>
        </a>
        <a href="#categories-section" class="dot-link" data-dot-target="categories-section" aria-label="Categories">
            <span class="dot-circle"></span>
            <span class="dot-tooltip">02 &middot; Categories</span>
        </a>
        <a href="#featured-section" class="dot-link" data-dot-target="featured-section" aria-label="Featured Products">
            <span class="dot-circle"></span>
            <span class="dot-tooltip">03 &middot; Featured</span>
        </a>
    </nav>

    <!-- Section 1: Full-Viewport Sunset & Boutique Vector Hero -->
    <section id="hero-section" class="vector-hero" data-scroll-section>
        <!-- Minimal Floating Top Header inside Hero -->
        <header class="hero-topbar">
            <a href="{{ route('home') }}" class="hero-logo">
                <span class="hero-logo-badge">A</span>
                <span>ANGKON<br><small>SHOP</small></span>
            </a>

            <div class="hero-top-links">
                <a href="{{ route('shop') }}">SHOP</a>
                <a href="#categories-section">CATEGORIES</a>
                <a href="{{ route('auth.preview') }}">ACCOUNT</a>
                <a href="{{ route('monitor.index') }}">MONITOR</a>
                <button type="button" class="hero-cart-pill" data-open-cart>
                    BAG (<span id="cart-count">0</span>)
                </button>
            </div>
        </header>

        <!-- Full-Width & Full-Height Layered Vector Scene -->
        <svg class="hero-scene-svg" viewBox="0 0 1440 820" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
            <defs>
                <linearGradient id="skyGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#ff9a8b" />
                    <stop offset="42%" stop-color="#ffb199" />
                    <stop offset="76%" stop-color="#ffd1a9" />
                    <stop offset="100%" stop-color="#7c5295" />
                </linearGradient>

                <radialGradient id="sunGlow" cx="50%" cy="56%" r="42%">
                    <stop offset="0%" stop-color="#fff4d6" stop-opacity="0.95" />
                    <stop offset="45%" stop-color="#ffba92" stop-opacity="0.55" />
                    <stop offset="100%" stop-color="#ff9a8b" stop-opacity="0" />
                </radialGradient>

                <linearGradient id="groundGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#6b443b" />
                    <stop offset="100%" stop-color="#3c2321" />
                </linearGradient>

                <linearGradient id="windowGlow" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#fffbeb" />
                    <stop offset="100%" stop-color="#fde68a" />
                </linearGradient>
            </defs>

            <!-- Sky + Sun Halo -->
            <rect width="1440" height="820" fill="url(#skyGrad)" />
            <circle cx="720" cy="445" r="390" fill="url(#sunGlow)" class="svg-sun-pulse" />

            <!-- Drifting Clouds -->
            <g class="svg-cloud-slow" opacity="0.35" fill="#fff5eb">
                <ellipse cx="260" cy="150" rx="95" ry="22" />
                <ellipse cx="310" cy="142" rx="60" ry="18" />
                <ellipse cx="1140" cy="185" rx="110" ry="20" />
                <ellipse cx="1195" cy="175" rx="62" ry="16" />
            </g>

            <!-- Far Purple Mountain Peaks -->
            <path d="M0,560 L0,330 L95,255 L165,295 L255,175 L340,210 L410,120 L505,120 L545,255 L615,320 L690,410 L795,380 L895,280 L975,260 L1050,210 L1140,145 L1235,145 L1305,245 L1375,220 L1440,285 L1440,560 Z" fill="#3b1d6a" />

            <!-- Mid Misty Violet Ridges -->
            <path d="M0,585 L0,430 L110,360 L215,405 L335,345 L465,425 L590,395 L720,445 L865,375 L995,430 L1120,365 L1265,415 L1380,355 L1440,395 L1440,585 Z" fill="#685386" opacity="0.88" />

            <!-- Soft Foreground Horizon Hills -->
            <path d="M0,610 Q240,545 480,585 T980,575 T1440,590 L1440,635 L0,635 Z" fill="#826888" opacity="0.65" />

            <!-- Ground Floor -->
            <rect x="0" y="610" width="1440" height="210" fill="url(#groundGrad)" />
            <ellipse cx="720" cy="645" rx="370" ry="18" fill="#271413" opacity="0.45" />
            <ellipse cx="305" cy="648" rx="155" ry="14" fill="#271413" opacity="0.4" />

            <!-- Left Companion Delivery Cart / Kiosk Trailer (echoing demo composition) -->
            <g transform="translate(155, 465)" class="svg-cart-float">
                <!-- Trailer Body -->
                <rect x="0" y="18" width="235" height="132" rx="6" fill="#4e302b" />
                <polygon points="235,18 288,36 288,142 235,150" fill="#361e1a" />
                <!-- Serving Hatch -->
                <rect x="24" y="44" width="108" height="58" rx="3" fill="#2a1614" />
                <polygon points="24,44 132,44 122,82 14,82" fill="#c988a5" opacity="0.92" />
                <!-- Brand Mark on Trailer -->
                <text x="182" y="86" fill="#e5b899" font-size="20" font-weight="800" text-anchor="middle" font-family="system-ui, sans-serif">ANGKON</text>
                <text x="182" y="106" fill="#f5d0b5" font-size="11" font-weight="700" text-anchor="middle" letter-spacing="2" font-family="system-ui, sans-serif">EXPRESS</text>
                <!-- Wheels -->
                <circle cx="88" cy="154" r="24" fill="#1e1413" />
                <circle cx="88" cy="154" r="11" fill="#8e7975" />
                <circle cx="144" cy="154" r="24" fill="#1e1413" />
                <circle cx="144" cy="154" r="11" fill="#8e7975" />
            </g>

            <!-- Centerpiece Angkon Shop Boutique Pavilion -->
            <g transform="translate(460, 290)">
                <!-- Pavilion Base Platform -->
                <rect x="-16" y="328" width="552" height="22" rx="4" fill="#d6b39b" />
                <rect x="-6" y="346" width="532" height="8" fill="#8a624f" opacity="0.45" />

                <!-- Interior Back Wall -->
                <rect x="34" y="102" width="452" height="226" fill="#ebd3c3" />
                <!-- Subtle Interior Sunset Mural Accent -->
                <path d="M58,328 L58,245 Q130,205 210,235 T370,220 T462,250 L462,328 Z" fill="#4c3b6e" opacity="0.88" />

                <!-- Warm Glowing Shop Window -->
                <rect x="185" y="160" width="150" height="122" rx="4" fill="url(#windowGlow)" stroke="#5c382c" stroke-width="6" class="svg-window-glow" />
                <!-- Window Mullions & Shelves -->
                <line x1="260" y1="160" x2="260" y2="282" stroke="#5c382c" stroke-width="4" />
                <line x1="185" y1="220" x2="335" y2="220" stroke="#5c382c" stroke-width="4" />
                <!-- Silhouetted Shelf Goods Inside Window -->
                <rect x="200" y="192" width="16" height="26" rx="2" fill="#0d9488" />
                <rect x="222" y="186" width="18" height="32" rx="2" fill="#f97316" />
                <rect x="276" y="194" width="20" height="24" rx="2" fill="#0f766e" />
                <rect x="302" y="184" width="16" height="34" rx="2" fill="#6366f1" />
                <rect x="202" y="250" width="26" height="28" rx="3" fill="#be123c" />
                <rect x="282" y="246" width="32" height="32" rx="3" fill="#0d9488" />

                <!-- Hanging Neon OPEN Sign -->
                <rect x="92" y="184" width="60" height="26" rx="4" fill="#1e1b2e" stroke="#f97316" stroke-width="2" />
                <text x="122" y="201" fill="#fb923c" font-size="12" font-weight="800" text-anchor="middle" letter-spacing="1.5" font-family="system-ui, sans-serif">OPEN</text>

                <!-- Patio Table & Chairs -->
                <rect x="98" y="274" width="54" height="6" rx="2" fill="#2c1c1a" />
                <rect x="122" y="280" width="6" height="44" fill="#2c1c1a" />
                <path d="M84,284 L106,284 L112,324 L88,324 Z" fill="#f59e0b" />
                <path d="M138,284 L162,284 L156,324 L132,324 Z" fill="#0ea5e9" />

                <!-- Left & Right Pillars -->
                <rect x="24" y="102" width="36" height="226" fill="#d9b29c" />
                <rect x="52" y="102" width="8" height="226" fill="#b48973" />
                <rect x="460" y="102" width="36" height="226" fill="#d9b29c" />
                <rect x="452" y="102" width="8" height="226" fill="#b48973" />

                <!-- Storefront Fascia / Signboard -->
                <rect x="0" y="0" width="520" height="106" rx="4" fill="#3b2019" />
                <rect x="0" y="96" width="520" height="10" fill="#26120d" />

                <!-- Store Sign Text -->
                <text x="260" y="54" fill="#7dd3fc" font-size="38" font-weight="900" text-anchor="middle" letter-spacing="2" font-family="system-ui, sans-serif">
                    ANGKON <tspan fill="#fbbf24">SHOP</tspan>
                </text>
                <text x="260" y="82" fill="#fef3c7" font-size="15" font-weight="800" text-anchor="middle" letter-spacing="3.5" font-family="system-ui, sans-serif">
                    DIRECT ONLINE STORE
                </text>
            </g>
        </svg>

        <!-- Right-Side Interactive Paper Bag CTA -> Opens Distraction-Free Shop -->
        <a href="{{ route('shop') }}" class="hero-bag-cta" aria-label="Open Shop Page">
            <span class="bag-badge">ENTER STORE</span>
            <svg class="paper-bag-svg" viewBox="0 0 110 124" aria-hidden="true">
                <!-- Bag Back Rim -->
                <path d="M22,34 L88,34 L84,26 L26,26 Z" fill="#b45309" />
                <!-- Twine Handles -->
                <path d="M38,34 C38,12 72,12 72,34" fill="none" stroke="#fef3c7" stroke-width="5" stroke-linecap="round" />
                <!-- Main Paper Bag Body -->
                <polygon points="18,34 92,34 99,112 11,112" fill="#f59e0b" />
                <polygon points="72,34 92,34 99,112 78,112" fill="#d97706" />
                <!-- Folded Top Cuff -->
                <rect x="18" y="34" width="74" height="14" fill="#fbbf24" />
                <!-- Store Stamp on Bag -->
                <circle cx="48" cy="76" r="18" fill="#0f766e" />
                <text x="48" y="81" fill="#ffffff" font-size="15" font-weight="900" text-anchor="middle" font-family="system-ui, sans-serif">A</text>
            </svg>
            <span class="bag-label">OPEN SHOP</span>
            <span class="bag-sub">No distractions &rarr;</span>
        </a>

        <!-- Bottom-Center Scroll Prompt -->
        <a href="#categories-section" class="hero-scroll-cue">
            <span>SCROLL</span>
            <span class="scroll-chevron">&#8964;</span>
        </a>
    </section>

    <!-- Section 2: Categories Showcase -->
    <section id="categories-section" class="landing-section" data-scroll-section>
        <div class="container">
            <div class="shelf-header">
                <h2 class="shelf-title">Browse Categories</h2>
                <a href="{{ route('shop') }}" class="see-all">Open Full Shop &rarr;</a>
            </div>

            <div class="cat-grid reveal-on-scroll">
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('shop', ['category' => $cat->slug]) }}"
                        class="cat-tile"
                        style="background:{{ $cat->accent_bg }};"
                    >
                        <span class="cat-tile-icon">{{ $cat->icon ?: '🛍️' }}</span>
                        <span class="cat-tile-name">{{ $cat->name }}</span>
                        <span class="cat-tile-count">{{ $cat->listings_count }} items</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 3: Featured Storefront Picks -->
    <section id="featured-section" class="landing-section landing-section-alt" data-scroll-section>
        <div class="container">
            <div class="shelf-header">
                <h2 class="shelf-title">Featured Products</h2>
                <a href="{{ route('shop') }}" class="btn btn-primary btn-sm">Shop All Products &rarr;</a>
            </div>

            <div class="product-grid reveal-on-scroll">
                @foreach ($featuredListings as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
@endsection
