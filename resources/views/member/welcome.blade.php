<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Toko Pancing Pak Haji — Alat Pancing & Umpan Berkualitas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Bebas Neue', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        surface: '#0f1923',
                        panel: '#1a2535',
                        card: '#1e2d3d',
                        amber: {
                            350: '#fbbf24',
                            400: '#f59e0b',
                            500: '#d97706',
                        }
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.6s ease forwards',
                        'fade-in': 'fadeIn 0.5s ease forwards',
                        'slide-right': 'slideRight 0.5s ease forwards',
                        'slide-left': 'slideLeft 0.5s ease forwards',
                        'pulse-slow': 'pulse 3s ease-in-out infinite',
                    }
                }
            }
        }
    </script>

    <style>
        /* ── Reset & Base ── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            background-color: #0f1923;
            color: #e2e8f0;
            overflow-x: hidden;
        }

        /* ── CSS Variables ── */
        :root {
            --amber: #f59e0b;
            --amber-light: #fbbf24;
            --amber-dark: #d97706;
            --surface: #0f1923;
            --panel: #1a2535;
            --card: #1e2d3d;
            --border: rgba(255, 255, 255, 0.06);
            --text-muted: #94a3b8;
        }

        /* ── Typography ── */
        .font-display {
            font-family: 'Bebas Neue', sans-serif;
        }

        /* ── Scroll Reveal System ── */
        .reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal.reveal--left {
            transform: translateX(-40px);
        }

        .reveal.reveal--right {
            transform: translateX(40px);
        }

        .reveal.reveal--scale {
            transform: translateY(20px) scale(0.96);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none;
        }

        .reveal-delay-1 {
            transition-delay: 0.1s;
        }

        .reveal-delay-2 {
            transition-delay: 0.2s;
        }

        .reveal-delay-3 {
            transition-delay: 0.3s;
        }

        .reveal-delay-4 {
            transition-delay: 0.4s;
        }

        .reveal-delay-5 {
            transition-delay: 0.5s;
        }

        /* ── Navbar ── */
        #navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(15, 25, 35, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        #navbar.scrolled {
            background: rgba(15, 25, 35, 0.98);
            box-shadow: 0 4px 32px rgba(0, 0, 0, 0.4);
        }

        /* ── Search Bar ── */
        .search-wrapper {
            position: relative;
            transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .search-input {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid transparent;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--amber);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* ── Hero ── */
        .hero-bg {
            background:
                radial-gradient(ellipse 80% 60% at 60% 40%, rgba(245, 158, 11, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse 50% 80% at 10% 80%, rgba(245, 158, 11, 0.05) 0%, transparent 50%),
                #0f1923;
        }

        .hero-grid {
            background-image:
                linear-gradient(rgba(245, 158, 11, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245, 158, 11, 0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .hero-title-line {
            display: block;
            overflow: hidden;
        }

        .hero-title-line span {
            display: block;
            transform: translateY(105%);
            animation: titleReveal 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .hero-title-line:nth-child(2) span {
            animation-delay: 0.12s;
        }

        .hero-title-line:nth-child(3) span {
            animation-delay: 0.24s;
        }

        @keyframes titleReveal {
            to {
                transform: translateY(0);
            }
        }

        .hero-badge {
            opacity: 0;
            animation: fadeUp 0.6s ease 0.5s forwards;
        }

        .hero-desc {
            opacity: 0;
            animation: fadeUp 0.6s ease 0.65s forwards;
        }

        .hero-cta {
            opacity: 0;
            animation: fadeUp 0.6s ease 0.8s forwards;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Scroll indicator ── */
        .scroll-indicator {
            opacity: 0;
            animation: fadeUp 0.6s ease 1.1s forwards;
        }

        @keyframes bounce-gentle {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(6px);
            }
        }

        .bounce-gentle {
            animation: bounce-gentle 1.8s ease-in-out infinite;
        }

        /* ── Category Cards ── */
        .category-card {
            position: relative;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                border-color 0.3s ease,
                box-shadow 0.3s ease;
        }

        .category-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.12) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-4px);
            border-color: rgba(245, 158, 11, 0.4);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(245, 158, 11, 0.1);
        }

        .category-card:hover::before {
            opacity: 1;
        }

        .category-card .cat-icon {
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .category-card:hover .cat-icon {
            transform: scale(1.15) rotate(-5deg);
        }

        /* ── Product Cards ── */
        .product-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                border-color 0.3s ease,
                box-shadow 0.35s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            border-color: rgba(245, 158, 11, 0.35);
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(245, 158, 11, 0.08);
        }

        .product-card .product-img {
            background: linear-gradient(135deg, #1a2535 0%, #0f1923 100%);
            transition: background 0.3s ease;
        }

        .product-card:hover .product-img {
            background: linear-gradient(135deg, #1e2d3d 0%, #162030 100%);
        }

        .product-card .add-btn {
            transform: translateY(8px);
            opacity: 0;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                opacity 0.3s ease;
        }

        .product-card:hover .add-btn {
            transform: translateY(0);
            opacity: 1;
        }

        /* ── Rating Stars ── */
        .stars {
            color: var(--amber);
            letter-spacing: 2px;
        }

        /* ── Badge ── */
        .badge-amber {
            background: rgba(245, 158, 11, 0.15);
            color: var(--amber-light);
            border: 1px solid rgba(245, 158, 11, 0.25);
        }

        .badge-green {
            background: rgba(34, 197, 94, 0.12);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .badge-red {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* ── News/Terbaru Cards ── */
        .news-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                border-color 0.3s ease,
                box-shadow 0.35s ease;
        }

        .news-card:hover {
            transform: translateY(-5px);
            border-color: rgba(245, 158, 11, 0.3);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
        }

        /* ── Section Divider ── */
        .section-line {
            width: 3rem;
            height: 3px;
            background: linear-gradient(90deg, var(--amber), transparent);
            border-radius: 2px;
        }

        /* ── Floating Chat ── */
        .fab-chat {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 200;
            width: 56px;
            height: 56px;
            background: var(--amber);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 24px rgba(245, 158, 11, 0.45);
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
                box-shadow 0.3s ease;
            animation: fabIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 1.5s both;
        }

        .fab-chat:hover {
            transform: scale(1.12);
            box-shadow: 0 8px 32px rgba(245, 158, 11, 0.55);
        }

        @keyframes fabIn {
            from {
                opacity: 0;
                transform: scale(0) rotate(-90deg);
            }

            to {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .fab-pulse::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid rgba(245, 158, 11, 0.5);
            animation: fabPulse 2s ease-in-out infinite;
        }

        @keyframes fabPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.2);
                opacity: 0;
            }
        }

        /* ── Filter Bar ── */
        .filter-chip {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .filter-chip:hover,
        .filter-chip.active {
            background: rgba(245, 158, 11, 0.15);
            border-color: var(--amber);
            color: var(--amber-light);
        }

        /* ── Cart Side Panel ── */
        #cart-panel {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(360px, 100vw);
            background: var(--panel);
            z-index: 300;
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border-left: 1px solid var(--border);
            overflow-y: auto;
        }

        #cart-panel.open {
            transform: translateX(0);
        }

        #cart-overlay {
            position: fixed;
            inset: 0;
            z-index: 299;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        #cart-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }

        /* ── Horizontal scroll on mobile for categories ── */
        .cat-scroll {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .cat-scroll::-webkit-scrollbar {
            display: none;
        }

        /* ── Promo Banner ── */
        .promo-banner {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(245, 158, 11, 0.05) 100%);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        /* ── Countdown ── */
        .countdown-box {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        /* ── Toast Notification ── */
        #toast {
            position: fixed;
            bottom: 5.5rem;
            right: 1.5rem;
            z-index: 400;
            background: var(--panel);
            border: 1px solid rgba(245, 158, 11, 0.3);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
            max-width: 260px;
        }

        #toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* ── Smooth progress bar ── */
        #scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--amber), var(--amber-light));
            z-index: 999;
            width: 0%;
            transition: width 0.1s linear;
        }
    </style>
</head>

<body>

    <!-- ── Scroll Progress Bar ── -->
    <div id="scroll-progress"></div>

    <!-- ── Floating Chat Button ── -->
    <div class="fab-chat fab-pulse" id="fab-chat" title="Chat dengan kami">
        <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 3v-3z" />
        </svg>
    </div>

    <!-- ── Toast ── -->
    <div id="toast">
        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span id="toast-msg" class="text-slate-200">Ditambahkan ke keranjang</span>
    </div>

    <!-- ── Cart Overlay ── -->
    <div id="cart-overlay" onclick="toggleCart()"></div>

    <!-- ── Cart Panel ── -->
    <div id="cart-panel">
        <div class="flex items-center justify-between p-5 border-b border-white/5">
            <h2 class="font-display text-2xl tracking-wider text-white">KERANJANG</h2>
            <button onclick="toggleCart()" class="p-2 text-slate-400 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="p-5">
            <div id="cart-items" class="space-y-3"></div>
            <div id="cart-empty" class="text-center py-16 text-slate-500">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <p class="text-sm">Keranjang masih kosong</p>
            </div>
        </div>
        <div id="cart-footer" class="hidden p-5 border-t border-white/5">
            <div class="flex justify-between mb-4 text-sm">
                <span class="text-slate-400">Subtotal</span>
                <span id="cart-total" class="text-white font-semibold"></span>
            </div>
            <a href="#"
                class="block w-full py-3 bg-amber-400 hover:bg-amber-300 text-gray-900 font-bold text-sm text-center rounded-lg transition-colors">
                CHECKOUT
            </a>
        </div>
    </div>

    <!-- ── TOP BAR ── -->
    <div style="background:#060e16;" class="text-slate-500 text-xs border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-8">
                <span class="hidden sm:block">🎣 Gratis ongkir untuk pembelian di atas Rp 500.000</span>
                <div class="flex items-center gap-4 ml-auto">
                    <a href="#" class="hover:text-slate-300 transition-colors">Cari Toko</a>
                    <span class="text-white/10">|</span>
                    <a href="#" class="hover:text-slate-300 transition-colors">Bantuan</a>
                    <span class="text-white/10">|</span>
                    <a href="{{ route('login') ?? '#' }}" class="hover:text-amber-400 transition-colors font-medium text-amber-500">Masuk</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ── NAVBAR ── -->
    <nav id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 md:h-16 gap-3">

                <!-- Logo -->
                <a href="/" class="flex items-center gap-2.5 flex-shrink-0">
                    <div class="w-9 h-9 bg-amber-400 rounded-lg flex items-center justify-center shadow-lg shadow-amber-400/20">
                        <svg class="w-5 h-5 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div class="leading-none">
                        <span class="font-display text-xl tracking-wider text-white">PAK HAJI</span>
                        <span class="font-display text-sm tracking-widest text-amber-400 block -mt-0.5">PANCING</span>
                    </div>
                </a>

                <!-- Category Nav Desktop -->
                <div class="hidden lg:flex items-center gap-0.5 text-sm flex-1 justify-center">
                    @php $cats = ['Joran','Reel','Umpan','Senar','Kail','Aksesoris','#Diskon']; @endphp
                    @foreach($cats as $cat)
                    <a href="#"
                        class="{{ $cat === '#Diskon' ? 'text-amber-400 font-semibold' : 'text-slate-400' }} px-3 py-2 hover:text-amber-400 hover:bg-white/5 rounded-md transition-all duration-200 font-medium">
                        {{ $cat }}
                    </a>
                    @endforeach
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-1 md:gap-2">

                    <!-- Search Desktop -->
                    <div class="relative hidden md:block">
                        <input id="search-desktop" type="text" placeholder="Cari produk pancing..."
                            class="search-input text-sm text-slate-300 placeholder-slate-500 rounded-lg px-4 py-2 pr-10 w-52 lg:w-64 transition-all">
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <!-- Cart Button -->
                    <button onclick="toggleCart()"
                        class="relative p-2.5 text-slate-400 hover:text-amber-400 transition-colors rounded-lg hover:bg-white/5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span id="cart-badge"
                            class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-amber-400 text-gray-900 text-[10px] font-bold rounded-full flex items-center justify-center hidden">
                            0
                        </span>
                    </button>

                    <!-- Mobile Search Toggle -->
                    <button id="search-toggle"
                        class="md:hidden p-2.5 text-slate-400 hover:text-amber-400 transition-colors rounded-lg hover:bg-white/5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>

                    <!-- Mobile Menu Toggle -->
                    <button id="mobile-menu-button"
                        class="lg:hidden p-2.5 text-slate-400 hover:text-amber-400 transition-colors rounded-lg hover:bg-white/5">
                        <svg id="icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Search Bar -->
            <div id="mobile-search" class="hidden pb-3">
                <div class="relative">
                    <input type="text" placeholder="Cari produk pancing..."
                        class="search-input w-full text-sm text-slate-300 placeholder-slate-500 rounded-lg px-4 py-2.5 pr-10">
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden lg:hidden border-t border-white/5 py-3">
                <div class="grid grid-cols-3 gap-1">
                    @foreach($cats as $cat)
                    <a href="#"
                        class="{{ $cat === '#Diskon' ? 'text-amber-400 font-semibold' : 'text-slate-400' }} py-2.5 text-center text-sm font-medium hover:text-amber-400 hover:bg-white/5 rounded-md transition-all">
                        {{ $cat }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </nav>

    <!-- ── HERO ── -->
    <section class="hero-bg relative min-h-[88vh] flex flex-col justify-center overflow-hidden">
        <div class="hero-grid absolute inset-0 pointer-events-none"></div>

        <!-- Decorative circles -->
        <div class="absolute top-1/4 right-1/4 w-64 h-64 rounded-full"
            style="background: radial-gradient(circle, rgba(245,158,11,0.08) 0%, transparent 70%); filter: blur(40px);"></div>
        <div class="absolute bottom-1/3 left-1/4 w-48 h-48 rounded-full"
            style="background: radial-gradient(circle, rgba(245,158,11,0.06) 0%, transparent 70%); filter: blur(32px);"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl">
                <!-- Badge -->
                <div class="hero-badge inline-flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span class="text-amber-400 text-xs font-semibold tracking-[0.2em] uppercase">Toko Pancing Terpercaya Sejak 2005</span>
                </div>

                <!-- Title -->
                <h1 class="font-display mb-6 leading-none">
                    <span class="hero-title-line block text-5xl sm:text-7xl lg:text-8xl text-white">
                        <span>PERLENGKAPAN</span>
                    </span>
                    <span class="hero-title-line block text-5xl sm:text-7xl lg:text-8xl text-amber-400">
                        <span>PANCING</span>
                    </span>
                    <span class="hero-title-line block text-5xl sm:text-7xl lg:text-8xl text-white">
                        <span>BERKUALITAS</span>
                    </span>
                </h1>

                <!-- Description -->
                <p class="hero-desc text-slate-400 text-base sm:text-lg max-w-md mb-10 leading-relaxed">
                    Joran, reel, umpan, dan aksesoris profesional. Kualitas terjamin, harga bersahabat, dikirim ke seluruh Indonesia.
                </p>

                <!-- CTAs -->
                <div class="hero-cta flex flex-wrap gap-3">
                    <a href="#katalog"
                        class="inline-flex items-center gap-2 px-7 py-3.5 bg-amber-400 hover:bg-amber-300 text-gray-900 text-sm font-bold rounded-lg transition-all shadow-lg shadow-amber-400/20 hover:shadow-amber-400/30 hover:-translate-y-0.5">
                        BELANJA SEKARANG
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                    <a href="#kategori"
                        class="inline-flex items-center gap-2 px-7 py-3.5 border border-white/15 hover:border-amber-400/40 text-slate-300 hover:text-white text-sm font-semibold rounded-lg transition-all hover:-translate-y-0.5">
                        LIHAT KATEGORI
                    </a>
                </div>

                <!-- Stats -->
                <div class="hero-badge flex flex-wrap gap-6 mt-10 pt-8 border-t border-white/8">
                    @php $stats = [['1000+','Produk Tersedia'],['500+','Member Aktif'],['99%','Kepuasan Pelanggan']]; @endphp
                    @foreach($stats as $stat)
                    <div>
                        <p class="font-display text-2xl sm:text-3xl text-amber-400">{{ $stat[0] }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $stat[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="scroll-indicator absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2">
            <span class="text-slate-600 text-xs tracking-widest">SCROLL</span>
            <div class="bounce-gentle">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>
    </section>

    <!-- ── PROMO BANNER ── -->
    <section class="py-4 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="promo-banner rounded-xl px-5 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 reveal">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">🎉</span>
                    <div>
                        <p class="text-sm font-semibold text-white">Flash Sale Akhir Bulan!</p>
                        <p class="text-xs text-slate-400">Diskon hingga 40% untuk produk pilihan. Berakhir dalam:</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="countdown-box rounded-lg px-3 py-1.5 text-center min-w-[48px]">
                        <span id="cd-hours" class="font-display text-xl text-amber-400 block leading-none">12</span>
                        <span class="text-[10px] text-slate-500">JAM</span>
                    </div>
                    <span class="text-amber-400 font-bold">:</span>
                    <div class="countdown-box rounded-lg px-3 py-1.5 text-center min-w-[48px]">
                        <span id="cd-mins" class="font-display text-xl text-amber-400 block leading-none">34</span>
                        <span class="text-[10px] text-slate-500">MENIT</span>
                    </div>
                    <span class="text-amber-400 font-bold">:</span>
                    <div class="countdown-box rounded-lg px-3 py-1.5 text-center min-w-[48px]">
                        <span id="cd-secs" class="font-display text-xl text-amber-400 block leading-none">59</span>
                        <span class="text-[10px] text-slate-500">DETIK</span>
                    </div>
                    <a href="#" class="ml-2 px-4 py-2 bg-amber-400 hover:bg-amber-300 text-gray-900 text-xs font-bold rounded-lg transition-all">
                        LIHAT →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ── KATEGORI ── -->
    <section id="kategori" class="py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-8 reveal">
                <div>
                    <div class="section-line mb-3"></div>
                    <p class="text-amber-400 text-xs font-semibold tracking-[0.2em] uppercase mb-1">Temukan yang Kamu Butuhkan</p>
                    <h2 class="font-display text-3xl md:text-4xl text-white tracking-wider">KATEGORI PRODUK</h2>
                </div>
                <a href="#" class="text-xs text-slate-500 hover:text-amber-400 font-medium transition-colors hidden sm:block">
                    Semua Kategori →
                </a>
            </div>

            <!-- Category Grid -->
            @php
            $categories = [
            ['emoji'=>'🎣','name'=>'Joran','count'=>'48 Produk','color'=>'from-blue-900/40'],
            ['emoji'=>'⚙️','name'=>'Reel','count'=>'32 Produk','color'=>'from-purple-900/40'],
            ['emoji'=>'🪱','name'=>'Umpan','count'=>'65 Produk','color'=>'from-green-900/40'],
            ['emoji'=>'🧵','name'=>'Senar','count'=>'29 Produk','color'=>'from-cyan-900/40'],
            ['emoji'=>'🪝','name'=>'Kail','count'=>'80 Produk','color'=>'from-red-900/40'],
            ['emoji'=>'🎒','name'=>'Aksesoris','count'=>'54 Produk','color'=>'from-orange-900/40'],
            ['emoji'=>'🧤','name'=>'Pakaian','count'=>'21 Produk','color'=>'from-pink-900/40'],
            ['emoji'=>'⛺','name'=>'Perlengkapan','count'=>'17 Produk','color'=>'from-yellow-900/40'],
            ];
            @endphp

            <!-- Mobile: horizontal scroll -->
            <div class="flex gap-3 overflow-x-auto cat-scroll pb-2 sm:hidden">
                @foreach($categories as $i => $cat)
                <a href="#" class="category-card flex-shrink-0 w-28 p-4 text-center bg-gradient-to-b {{ $cat['color'] }} to-transparent">
                    <span class="cat-icon text-3xl block mb-2">{{ $cat['emoji'] }}</span>
                    <p class="text-sm font-semibold text-white">{{ $cat['name'] }}</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $cat['count'] }}</p>
                </a>
                @endforeach
            </div>

            <!-- Desktop: grid -->
            <div class="hidden sm:grid sm:grid-cols-4 lg:grid-cols-8 gap-3">
                @foreach($categories as $i => $cat)
                <a href="#" class="category-card p-4 text-center bg-gradient-to-b {{ $cat['color'] }} to-transparent reveal reveal--scale reveal-delay-{{ min($i+1,5) }}">
                    <span class="cat-icon text-3xl md:text-4xl block mb-2.5">{{ $cat['emoji'] }}</span>
                    <p class="text-sm font-semibold text-white">{{ $cat['name'] }}</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $cat['count'] }}</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ── PRODUK TERLARIS ── -->
    <section id="katalog" class="py-12 md:py-16" style="background: linear-gradient(180deg, var(--surface) 0%, #0d1820 100%);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header + Filter -->
            <div class="reveal mb-6">
                <div class="flex items-end justify-between mb-5">
                    <div>
                        <div class="section-line mb-3"></div>
                        <p class="text-amber-400 text-xs font-semibold tracking-[0.2em] uppercase mb-1">Pilihan Para Pemancing</p>
                        <h2 class="font-display text-3xl md:text-4xl text-white tracking-wider">PRODUK TERLARIS</h2>
                    </div>
                    <a href="#" class="text-xs text-slate-500 hover:text-amber-400 font-medium transition-colors hidden sm:block">
                        Lihat Semua →
                    </a>
                </div>

                <!-- Filter Chips -->
                <div class="flex gap-2 overflow-x-auto cat-scroll pb-1">
                    <button class="filter-chip active px-4 py-1.5 text-xs font-semibold">Semua</button>
                    <button class="filter-chip px-4 py-1.5 text-xs font-medium text-slate-400">Joran</button>
                    <button class="filter-chip px-4 py-1.5 text-xs font-medium text-slate-400">Reel</button>
                    <button class="filter-chip px-4 py-1.5 text-xs font-medium text-slate-400">Umpan</button>
                    <button class="filter-chip px-4 py-1.5 text-xs font-medium text-slate-400">Senar</button>
                    <button class="filter-chip px-4 py-1.5 text-xs font-medium text-slate-400">Kail</button>
                    <button class="filter-chip px-4 py-1.5 text-xs font-medium text-slate-400">Aksesoris</button>
                </div>
            </div>

            <!-- Product Grid -->
            @php
            $products = [
            ['emoji'=>'🎣','badge'=>'Best Seller','badgeType'=>'amber','sold'=>234,'name'=>'Ugly Stik Elite Joran Carbon','price'=>589000,'originalPrice'=>750000,'rating'=>4.8,'stock'=>12],
            ['emoji'=>'⚙️','badge'=>'Best Seller','badgeType'=>'amber','sold'=>187,'name'=>'Penn Battle III 3000 Reel','price'=>875000,'originalPrice'=>null,'rating'=>4.9,'stock'=>8],
            ['emoji'=>'🪱','badge'=>'Terlaris','badgeType'=>'green','sold'=>450,'name'=>'Umpan Harian Ikan Mas Premium','price'=>12500,'originalPrice'=>15000,'rating'=>4.7,'stock'=>99],
            ['emoji'=>'🧵','badge'=>'Laris','badgeType'=>'amber','sold'=>312,'name'=>'Power Pro Spectra Senar 50lb','price'=>149000,'originalPrice'=>null,'rating'=>4.6,'stock'=>34],
            ['emoji'=>'🪝','badge'=>'Top Sale','badgeType'=>'amber','sold'=>521,'name'=>'Kail Premium No.1-10 (Set)','price'=>8500,'originalPrice'=>null,'rating'=>4.8,'stock'=>200],
            ['emoji'=>'🎒','badge'=>'Terpopuler','badgeType'=>'green','sold'=>198,'name'=>'Tackle Box 3 Lapis Waterproof','price'=>215000,'originalPrice'=>280000,'rating'=>4.7,'stock'=>5],
            ];
            @endphp

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">
                @foreach($products as $i => $p)
                <div class="product-card reveal reveal--scale reveal-delay-{{ min($i+1,5) }}"
                    data-name="{{ $p['name'] }}" data-price="{{ number_format($p['price'],0,',','.') }}">
                    <!-- Image Area -->
                    <div class="product-img aspect-square relative flex items-center justify-center p-6">
                        <span class="text-5xl md:text-6xl opacity-40">{{ $p['emoji'] }}</span>
                        <!-- Badge -->
                        <span class="absolute top-3 left-3 badge-{{ $p['badgeType'] }} text-[10px] font-bold px-2 py-0.5 rounded-full">
                            {{ $p['badge'] }}
                        </span>
                        @if($p['originalPrice'])
                        <span class="absolute top-3 right-3 badge-red text-[10px] font-bold px-2 py-0.5 rounded-full">
                            -{{ round((1 - $p['price']/$p['originalPrice'])*100) }}%
                        </span>
                        @endif
                        <!-- Add to Cart (hover) -->
                        <button onclick="addToCart(this)"
                            data-name="{{ $p['name'] }}" data-price="{{ number_format($p['price'],0,',','.') }}"
                            class="add-btn absolute bottom-3 inset-x-3 py-2 bg-amber-400 hover:bg-amber-300 text-gray-900 text-xs font-bold rounded-lg">
                            + Keranjang
                        </button>
                    </div>
                    <!-- Info -->
                    <div class="p-3 md:p-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="stars text-xs">★★★★★</div>
                            <span class="text-[11px] text-slate-500">{{ $p['rating'] }} · Terjual {{ $p['sold'] }}</span>
                        </div>
                        <p class="text-sm font-medium text-slate-200 leading-snug mb-2 line-clamp-2">{{ $p['name'] }}</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base font-bold text-white">Rp {{ number_format($p['price'],0,',','.') }}</p>
                                @if($p['originalPrice'])
                                <p class="text-[11px] text-slate-500 line-through">Rp {{ number_format($p['originalPrice'],0,',','.') }}</p>
                                @endif
                            </div>
                            @if($p['stock'] <= 10)
                                <span class="text-[10px] text-orange-400 font-medium">Sisa {{ $p['stock'] }}</span>
                                @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-8 reveal">
                <a href="#" class="inline-flex items-center gap-2 px-8 py-3 border border-white/10 hover:border-amber-400/40 text-slate-300 hover:text-white text-sm font-semibold rounded-lg transition-all hover:-translate-y-0.5">
                    LIHAT SEMUA PRODUK
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ── DIVIDER ── -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-px bg-gradient-to-r from-transparent via-white/8 to-transparent"></div>
    </div>

    <!-- ── PRODUK TERBARU ── -->
    <section class="py-12 md:py-16" style="background:#0d1820;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center mb-10 md:mb-12 reveal">
                <p class="text-amber-400 text-xs font-semibold tracking-[0.2em] uppercase mb-4">New Arrival</p>
                <div class="relative inline-block">
                    <h2 class="font-display text-5xl sm:text-6xl md:text-8xl text-white tracking-wider leading-none">PRODUK</h2>
                    <h2 class="font-display text-4xl sm:text-5xl md:text-7xl text-amber-400 tracking-wider leading-none ml-4 sm:ml-6 md:ml-10">TERBARU</h2>
                </div>
                <div class="w-16 h-0.5 bg-gradient-to-r from-amber-400 to-transparent mx-auto mt-4"></div>
            </div>

            <!-- News Grid -->
            @php
            $news = [
            ['emoji'=>'🎣','tag'=>'Edisi Terbatas','title'=>'8 Tahun Pak Haji — Peluncuran Sunrise Pack Edition','desc'=>'Paket edisi terbatas untuk merayakan perjalanan 8 tahun Toko Pak Haji. Dilengkapi joran dan reel premium dalam packaging eksklusif.','date'=>'24 Mei 2026'],
            ['emoji'=>'⚙️','tag'=>'New Release','title'=>'Reel Carbon Plate 2.0 — Standar Baru Racing Reel','desc'=>'Reel pancing terbaru dengan bodi carbon plate ringan namun kokoh, performa drag 12kg, cocok untuk casting jarak jauh.','date'=>'20 Mei 2026'],
            ['emoji'=>'🪱','tag'=>'Upgrade','title'=>'Umpan Premium 3.1 — Formula Baru Lebih Efektif','desc'=>'Refinement menyeluruh pada formula umpan harian kami. Aroma baru yang terbukti 30% lebih efektif menarik ikan.','date'=>'15 Mei 2026'],
            ['emoji'=>'🧵','tag'=>'Duo Launch','title'=>'Senar Glide 4.0 & Blast 3.0 Resmi Hadir','desc'=>'Dua varian senar terbaru — Glide untuk air tenang dan Blast untuk arus deras. Kekuatan tarik hingga 80lb.','date'=>'10 Mei 2026'],
            ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
                @foreach($news as $i => $item)
                <div class="news-card reveal reveal-delay-{{ $i+1 }}">
                    <div class="flex flex-col sm:flex-row h-full">
                        <!-- Image -->
                        <div class="sm:w-40 md:w-48 flex-shrink-0 flex items-center justify-center p-6 sm:p-8"
                            style="background: linear-gradient(135deg, #1a2535 0%, #0f1923 100%);">
                            <span class="text-5xl sm:text-6xl opacity-50">{{ $item['emoji'] }}</span>
                        </div>
                        <!-- Content -->
                        <div class="flex-1 p-5 flex flex-col justify-between border-l border-white/5">
                            <div>
                                <span class="badge-amber text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $item['tag'] }}</span>
                                <h3 class="text-sm md:text-base font-semibold text-white leading-snug mt-2 mb-2">{{ $item['title'] }}</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">{{ $item['desc'] }}</p>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-[11px] text-slate-600">{{ $item['date'] }}</span>
                                <a href="#"
                                    class="inline-flex items-center gap-1 text-amber-400 hover:text-amber-300 text-xs font-semibold transition-colors group">
                                    Selengkapnya
                                    <svg class="w-3 h-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ── WHY US ── -->
    <section class="py-12 md:py-16 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php
                $features = [
                ['icon'=>'🚚','title'=>'Gratis Ongkir','desc'=>'Pembelian ≥ Rp500rb'],
                ['icon'=>'✅','title'=>'Produk Original','desc'=>'100% bergaransi resmi'],
                ['icon'=>'🔄','title'=>'Retur Mudah','desc'=>'7 hari pengembalian'],
                ['icon'=>'💬','title'=>'Chat 24/7','desc'=>'Siap bantu kapan saja'],
                ];
                @endphp
                @foreach($features as $i => $feat)
                <div class="text-center p-5 rounded-xl border border-white/5 hover:border-amber-400/20 transition-colors reveal reveal-delay-{{ $i+1 }}">
                    <span class="text-3xl block mb-3">{{ $feat['icon'] }}</span>
                    <p class="text-sm font-semibold text-white mb-1">{{ $feat['title'] }}</p>
                    <p class="text-xs text-slate-500">{{ $feat['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ── FOOTER ── -->
    <footer style="background:#060e16; border-top: 1px solid rgba(255,255,255,0.05);" class="py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">

                <!-- Brand -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 bg-amber-400 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div class="leading-none">
                            <span class="font-display text-xl tracking-wider text-white">PAK HAJI</span>
                            <span class="font-display text-sm tracking-widest text-amber-400 block -mt-0.5">PANCING</span>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed mb-4">Toko perlengkapan pancing terlengkap dan terpercaya sejak 2005.</p>
                    <!-- Social Media -->
                    <div class="flex gap-2">
                        @foreach(['IG','FB','TK'] as $soc)
                        <a href="#" class="w-8 h-8 rounded-lg border border-white/10 flex items-center justify-center text-[10px] text-slate-500 hover:border-amber-400/40 hover:text-amber-400 transition-all">{{ $soc }}</a>
                        @endforeach
                    </div>
                </div>

                <!-- Links -->
                <div>
                    <h3 class="font-display tracking-wider text-white text-sm mb-4">TENTANG KAMI</h3>
                    <ul class="space-y-2.5 text-sm">
                        @foreach(['Tentang Toko','Metode Pembayaran','Kebijakan Privasi','Syarat & Ketentuan'] as $link)
                        <li><a href="#" class="text-slate-500 hover:text-amber-400 transition-colors">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="font-display tracking-wider text-white text-sm mb-4">LAYANAN</h3>
                    <ul class="space-y-2.5 text-sm">
                        @foreach(['Hubungi Kami','Pengembalian Barang','Lacak Pesanan','FAQ / Bantuan'] as $link)
                        <li><a href="#" class="text-slate-500 hover:text-amber-400 transition-colors">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="font-display tracking-wider text-white text-sm mb-4">KONTAK & JAM</h3>
                    <div class="space-y-3 text-sm">
                        <p class="text-slate-500">📍 Jl. Pemancing No.1, Kota Anda</p>
                        <p class="text-amber-400 font-medium">📞 +62 812-3456-7890</p>
                        <p class="text-slate-500">✉️ info@pakhajipancing.id</p>
                        <div class="pt-1">
                            <p class="text-slate-500 text-xs">Senin – Sabtu: 08.00 – 18.00</p>
                            <p class="text-slate-500 text-xs">Minggu & Libur: 09.00 – 15.00</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="border-t border-white/5 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-600">
                <p>© 2026 Toko Pancing Pak Haji. Semua hak cipta dilindungi.</p>
                <div class="flex items-center gap-3">
                    <span>Pembayaran:</span>
                    <div class="flex gap-2">
                        @foreach(['BCA','BNI','GOPAY','OVO','QRIS'] as $pm)
                        <span class="px-2 py-0.5 border border-white/10 rounded text-[10px] text-slate-500">{{ $pm }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ── SCRIPTS ── -->
    <script>
        (function() {
            /* ── Scroll Progress ── */
            const progressBar = document.getElementById('scroll-progress');
            window.addEventListener('scroll', () => {
                const pct = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
                progressBar.style.width = pct + '%';
            }, {
                passive: true
            });

            /* ── Navbar scroll effect ── */
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                navbar.classList.toggle('scrolled', window.scrollY > 10);
            }, {
                passive: true
            });

            /* ── Mobile Menu ── */
            document.getElementById('mobile-menu-button').addEventListener('click', () => {
                const menu = document.getElementById('mobile-menu');
                const iconOpen = document.getElementById('icon-open');
                const iconClose = document.getElementById('icon-close');
                menu.classList.toggle('hidden');
                iconOpen.classList.toggle('hidden');
                iconClose.classList.toggle('hidden');
            });

            /* ── Mobile Search ── */
            document.getElementById('search-toggle').addEventListener('click', () => {
                document.getElementById('mobile-search').classList.toggle('hidden');
            });

            /* ── Scroll Reveal ── */
            const revealEls = document.querySelectorAll('.reveal');
            const revealObs = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        revealObs.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -40px 0px'
            });
            revealEls.forEach(el => revealObs.observe(el));

            /* ── Filter Chips ── */
            document.querySelectorAll('.filter-chip').forEach(chip => {
                chip.addEventListener('click', function() {
                    document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            /* ── Cart State ── */
            let cartItems = [];
            let cartCount = 0;

            function updateCartUI() {
                const badge = document.getElementById('cart-badge');
                const empty = document.getElementById('cart-empty');
                const footer = document.getElementById('cart-footer');
                const itemsEl = document.getElementById('cart-items');
                const totalEl = document.getElementById('cart-total');

                if (cartCount > 0) {
                    badge.textContent = cartCount;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }

                if (cartItems.length === 0) {
                    empty.style.display = 'block';
                    footer.classList.add('hidden');
                    itemsEl.innerHTML = '';
                    return;
                }

                empty.style.display = 'none';
                footer.classList.remove('hidden');
                itemsEl.innerHTML = cartItems.map((item, i) => `
            <div class="flex items-center gap-3 p-3 rounded-lg bg-white/5">
                <span class="text-2xl flex-shrink-0">${item.emoji}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-white truncate">${item.name}</p>
                    <p class="text-xs text-amber-400">Rp ${item.price}</p>
                </div>
                <button onclick="removeFromCart(${i})" class="text-slate-600 hover:text-red-400 transition-colors flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `).join('');

                const total = cartItems.reduce((sum, item) => {
                    return sum + parseInt(item.price.replace(/\./g, ''));
                }, 0);
                totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            window.addToCart = function(btn) {
                const name = btn.getAttribute('data-name');
                const price = btn.getAttribute('data-price');
                const emoji = btn.closest('.product-card').querySelector('.product-img span').textContent.trim();
                cartItems.push({
                    name,
                    price,
                    emoji
                });
                cartCount++;
                updateCartUI();
                showToast('Ditambahkan: ' + name.substring(0, 25) + (name.length > 25 ? '...' : ''));
            };

            window.removeFromCart = function(i) {
                cartItems.splice(i, 1);
                cartCount = Math.max(0, cartCount - 1);
                updateCartUI();
            };

            /* ── Cart Panel ── */
            window.toggleCart = function() {
                const panel = document.getElementById('cart-panel');
                const overlay = document.getElementById('cart-overlay');
                panel.classList.toggle('open');
                overlay.classList.toggle('open');
            };

            /* ── Toast ── */
            let toastTimer;
            window.showToast = function(msg) {
                const toast = document.getElementById('toast');
                document.getElementById('toast-msg').textContent = msg;
                toast.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.remove('show'), 2500);
            };

            /* ── FAB Chat ── */
            document.getElementById('fab-chat').addEventListener('click', () => {
                showToast('Chat segera tersedia! 💬');
            });

            /* ── Countdown Timer ── */
            let totalSecs = 12 * 3600 + 34 * 60 + 59;

            function updateCountdown() {
                if (totalSecs <= 0) return;
                totalSecs--;
                const h = Math.floor(totalSecs / 3600);
                const m = Math.floor((totalSecs % 3600) / 60);
                const s = totalSecs % 60;
                document.getElementById('cd-hours').textContent = String(h).padStart(2, '0');
                document.getElementById('cd-mins').textContent = String(m).padStart(2, '0');
                document.getElementById('cd-secs').textContent = String(s).padStart(2, '0');
            }
            setInterval(updateCountdown, 1000);

        })();
    </script>

</body>

</html>a