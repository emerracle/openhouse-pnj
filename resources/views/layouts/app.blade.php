<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/palaojak.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/palaojak.png') }}">
    <title>@yield('title', 'Open House Politeknik Negeri Jakarta')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'spring-meadow': '#CAFFA6',
                        'teal-waters': '#204654',
                        'teal-deep': '#16333E',
                        'glacial-sky': '#A9E0F1',
                        'morning-mist': '#F7F9E1',
                    }
                }
            }
        }
    </script>
    <style>
        /* Timing eksklusif ala Apple / Linear */
        :root {
            --ease-premium: cubic-bezier(0.22, 1, 0.36, 1);
            --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.35s ease, color 0.35s ease;
        }

        html {
            scroll-behavior: smooth;
            /* Jarak di HP (navbar ~64px + pt-3 ~12px + ruang napas ~20px) */
            scroll-padding-top: 96px;
        }

        @media (min-width: 640px) {
            html {
                /* Jarak di Desktop/Tablet (navbar ~64px + pt-4 ~16px + ruang napas ~24px) */
                scroll-padding-top: 104px;
            }
        }

        /* Custom Selection Color */
        ::selection {
            background-color: #A9E0F1; /* Glacial Sky */
            color: #204654;            /* Teal Waters */
        }

        /* LIQUID GLASS SOLID (Tanpa Gradasi) - LIGHT MODE */
        .liquid-glass {
            background-color: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(32, 70, 84, 0.16);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.9), 0 16px 36px -14px rgba(32, 70, 84, 0.12);
        }

        /* Hover eksklusif untuk kartu & pill */
        .liquid-glass-hover {
            transition:
                transform 0.42s var(--ease-spring),
                box-shadow 0.38s var(--ease-premium),
                border-color 0.28s var(--ease-premium),
                background-color 0.28s var(--ease-premium);
            will-change: transform, box-shadow;
        }

        body:not(.dark) .liquid-glass-hover:hover {
            transform: translateY(-4px) scale(1.01);
            background-color: rgba(169, 224, 241, 0.28); /* Sentuhan Glacial Sky saat hover */
            border-color: rgba(32, 70, 84, 0.32);
            box-shadow:
                0 18px 34px -14px rgba(32, 70, 84, 0.22),
                0 6px 12px -6px rgba(169, 224, 241, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        /* Efek klik membal (tactile feedback) */
        .liquid-glass-hover:active {
            transform: translateY(-1px) scale(0.98);
            transition-duration: 0.12s;
        }

        /* LIQUID GLASS SOLID (Tanpa Gradasi) - DARK MODE */
        .dark .liquid-glass {
            background-color: rgba(32, 70, 84, 0.48);
            border: 1px solid rgba(169, 224, 241, 0.25);
            box-shadow: inset 0 1px 0 0 rgba(169, 224, 241, 0.2), 0 18px 38px -14px rgba(10, 24, 30, 0.65);
        }
        .dark .liquid-glass-hover:hover {
            background-color: rgba(32, 70, 84, 0.72);
            border-color: rgba(169, 224, 241, 0.55);
            box-shadow: inset 0 1px 0 0 rgba(247, 249, 225, 0.28), 0 0 28px -6px rgba(169, 224, 241, 0.25);
            transform: translateY(-3px);
        }

        /* ANIMASI GLIDE PILL NAVBAR */
        .nav-pill-glide {
            transition: transform 0.38s var(--ease-premium), width 0.38s var(--ease-premium), opacity 0.2s ease;
        }

        /* SCROLL REVEAL ANIMATION */
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s var(--ease-premium), transform 0.7s var(--ease-premium);
            will-change: opacity, transform;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* SUBTLE FLOATING ANIMATION (Hero Card) */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .animate-float {
            animation: floatSlow 5.5s ease-in-out infinite;
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Efek Sticker Double Outline (Teal + Putih) */
        .sticker-text {
            position: relative;
            display: inline-block;
            color: #F7F9E1; /* Morning Mist */
            -webkit-text-stroke: 0px transparent;
            paint-order: stroke fill;
        }
        .sticker-text::before,
        .sticker-text::after {
            content: attr(data-text);
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }
        .sticker-text::before {
            -webkit-text-stroke: 12px #204654;
            color: #204654;
            stroke-linejoin: round;
        }
        .sticker-text::after {
            -webkit-text-stroke: 20px #FFFFFF;
            color: #FFFFFF;
            z-index: -2;
            filter: drop-shadow(0 6px 10px rgba(32, 70, 84, 0.18));
        }

        /* Animasi Ornamen Playful (1.png - 6.png) */
        @keyframes floatGentle {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(3deg); }
        }
        @keyframes spinSlow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes pulseGrow {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.15) rotate(-5deg); }
        }
        @keyframes bouncePlayful {
            0%, 100% { transform: translateY(0) scale(1) rotate(0deg); }
            40% { transform: translateY(-18px) scale(0.95, 1.05) rotate(5deg); }
            60% { transform: translateY(0) scale(1.05, 0.95) rotate(-3deg); }
        }
        @keyframes floatSpin {
            0%, 100% { transform: translateY(0) rotate(0deg) scale(1); }
            50% { transform: translateY(-10px) rotate(180deg) scale(1.08); }
        }

        .anim-float-gentle { animation: floatGentle 5s ease-in-out infinite; }
        .anim-spin-slow { animation: spinSlow 12s linear infinite; }
        .anim-pulse-grow { animation: pulseGrow 6s ease-in-out infinite; }
        .anim-bounce-playful { animation: bouncePlayful 4s ease-in-out infinite; }
        .anim-float-spin { animation: floatSpin 8s ease-in-out infinite; }

        /* Animasi Melayang Kesana-Kemari (Diagonal Drift) */
        @keyframes driftRight {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(28px, -18px) rotate(12deg); }
            66% { transform: translate(-14px, 16px) rotate(-8deg); }
        }
        @keyframes driftLeft {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-30px, 20px) rotate(-15deg); }
        }
        @keyframes swayWide {
            0%, 100% { transform: translateX(0) rotate(-6deg); }
            50% { transform: translateX(22px) rotate(10deg); }
        }

        .anim-drift-right { animation: driftRight 9s ease-in-out infinite; }
        .anim-drift-left  { animation: driftLeft 11s ease-in-out infinite; }
        .anim-sway-wide   { animation: swayWide 7s ease-in-out infinite; }

        /* =================================================
           BUTTON SMOOTH & SPRINGY
        ================================================= */
        .btn-smooth {
            position: relative;
            transition:
                transform 0.42s var(--ease-spring),
                box-shadow 0.35s var(--ease-premium),
                background-color 0.28s ease,
                color 0.28s ease,
                opacity 0.25s ease;
            will-change: transform, box-shadow;
        }
        .btn-smooth:hover {
            transform: translateY(-3px) scale(1.02);
        }
        .btn-smooth:active {
            transform: translateY(0px) scale(0.96);
            transition-duration: 0.14s;
        }

        /* Efek Tombol Taktil Eksklusif (Lebih Halus) */
        .btn-tactile {
            position: relative;
            transition:
                transform 0.4s var(--ease-spring),
                box-shadow 0.35s var(--ease-premium),
                background-color 0.25s ease;
            will-change: transform, box-shadow;
        }
        body:not(.dark) .btn-tactile:hover {
            transform: translate(-2px, -3px);
            box-shadow: 4px 5px 0px #A9E0F1; /* Glacial Sky solid offset */
        }
        body:not(.dark) .btn-tactile:active {
            transform: translate(0px, 0px) scale(0.97);
            box-shadow: 0px 0px 0px #A9E0F1;
            transition-duration: 0.12s;
        }

        /* Efek Kilap Halus (Card Sheen) */
        .card-sheen {
            position: relative;
            overflow: hidden;
        }
        .card-sheen::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-130%) skewX(-18deg);
            pointer-events: none;
            transition: transform 0.85s var(--ease-premium);
        }
        body:not(.dark) .card-sheen::after {
            background: linear-gradient(
                90deg,
                transparent,
                rgba(169, 224, 241, 0.55),
                transparent
            );
        }
        .dark .card-sheen::after {
            background: linear-gradient(
                90deg,
                transparent,
                rgba(169, 224, 241, 0.22),
                transparent
            );
        }
        .card-sheen:hover::after {
            transform: translateX(130%) skewX(-18deg);
        }
    </style>
</head>
<body
    x-data="{
        darkMode: localStorage.getItem('oh_pnj_theme') ? localStorage.getItem('oh_pnj_theme') === 'dark' : false,
        mobileMenuOpen: false,
        activeNav: 'tentang',
        pillLeft: 0,
        pillWidth: 0,
        pillVisible: false,
        navItems: [
            { id: 'tentang', label: 'Tentang' },
            { id: 'agenda', label: 'Rangkaian Acara' },
            { id: 'jurusan', label: 'Jurusan & Prodi' },
            { id: 'jalur-masuk', label: 'Jalur Masuk' },
            { id: 'lokasi', label: 'Lokasi' },
            { id: 'faq', label: 'FAQ' },
        ],
        toggleTheme() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('oh_pnj_theme', this.darkMode ? 'dark' : 'light');
        },
        movePill(id) {
            this.activeNav = id;
            const el = document.getElementById('nav-' + id);
            if (el) {
                this.pillLeft = el.offsetLeft;
                this.pillWidth = el.offsetWidth;
                this.pillVisible = true;
            }
        },
        initScrollSpy() {
            this.$nextTick(() => {
                setTimeout(() => this.movePill(this.activeNav), 120);
            });
            window.addEventListener('resize', () => this.movePill(this.activeNav));

            // Observer untuk Scroll-Spy Navbar Pill
            const sections = this.navItems.map(i => document.getElementById(i.id)).filter(Boolean);
            const spy = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.movePill(entry.target.id);
                    }
                });
            }, { rootMargin: '-35% 0px -55% 0px', threshold: 0 });
            sections.forEach(s => spy.observe(s));

            // Observer untuk Scroll-Reveal Animasi
            const reveals = document.querySelectorAll('.reveal');
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            reveals.forEach(r => revealObserver.observe(r));
        }
    }"
    x-init="initScrollSpy()"
    :class="darkMode ? 'dark bg-teal-deep text-morning-mist' : 'bg-morning-mist text-teal-waters'"
    class="antialiased selection:bg-glacial-sky selection:text-teal-waters pb-24 sm:pb-0 relative overflow-x-hidden"
>

    <!-- PROGRESSIVE BLUR EDGE DI BAWAH NAVBAR (KHUSUS HP) -->
    <div class="pointer-events-none fixed inset-x-0 top-0 h-28 z-40 sm:hidden
                bg-gradient-to-b from-morning-mist/90 via-morning-mist/50 to-transparent
                dark:from-teal-deep/90 dark:via-teal-deep/50 dark:to-transparent
                backdrop-blur-md
                [mask-image:linear-gradient(to_bottom,black_50%,transparent_100%)]
                [-webkit-mask-image:linear-gradient(to_bottom,black_50%,transparent_100%)]">
    </div>

    <!-- FLOATING LIQUID GLASS NAVBAR WITH TAP PILL GLIDE -->
    <header class="sticky top-0 z-50 px-3 sm:px-6 pt-3 sm:pt-4">
        <div class="max-w-7xl mx-auto liquid-glass border-b-2 border-b-glacial-sky/80 dark:border-b-glacial-sky/40 rounded-2xl px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <!-- Brand Identity -->
            <a href="#" class="flex items-center gap-3 group shrink-0">
                <div class="w-12 h-12 rounded-xl p-0.5 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/PNJ.png') }}" alt="Logo PNJ" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-extrabold text-teal-waters dark:text-morning-mist text-sm sm:text-base tracking-tight leading-none">
                        OPEN HOUSE <span class="text-teal-waters/70 dark:text-spring-meadow">PNJ</span>
                    </span>
                    <span class="text-[11px] text-teal-waters/75 dark:text-glacial-sky font-medium mt-1">Politeknik Negeri Jakarta</span>
                </div>
            </a>

            <!-- Desktop Navigation with Sliding Pill Glide -->
            <nav class="hidden card-sheen lg:flex items-center relative p-1 rounded-xl bg-glacial-sky/25 dark:bg-teal-deep/45 border border-teal-waters/10 dark:border-glacial-sky/20">
                <!-- Kapsul / Pill yang meluncur -->
                <span
                    class="nav-pill-glide absolute top-1 bottom-1 left-0 rounded-lg bg-teal-waters dark:bg-spring-meadow pointer-events-none"
                    :style="`transform: translateX(${pillLeft}px); width: ${pillWidth}px; opacity: ${pillVisible ? 1 : 0};`"
                ></span>

                <template x-for="item in navItems" :key="item.id">
                    <a
                        :href="'#' + item.id"
                        :id="'nav-' + item.id"
                        @click="movePill(item.id)"
                        class="relative z-10 px-3.5 py-1.5 rounded-lg text-xs xl:text-sm font-bold whitespace-nowrap transition-colors duration-200"
                        :class="activeNav === item.id
                            ? 'text-spring-meadow dark:text-teal-waters'
                            : 'text-teal-waters/80 dark:text-morning-mist/85 hover:text-teal-waters dark:hover:text-spring-meadow'"
                        x-text="item.label"
                    ></a>
                </template>
            </nav>

            <!-- Action Buttons & Theme Switcher -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <button
                    @click="toggleTheme()"
                    :title="darkMode ? 'Beralih ke Mode Terang (Morning Mist)' : 'Beralih ke Mode Gelap (Teal Waters)'"
                    class="btn-smooth p-2.5 rounded-xl bg-glacial-sky/60 dark:bg-teal-waters/60 hover:bg-glacial-sky dark:hover:bg-teal-waters border border-teal-waters/15 dark:border-glacial-sky/30 text-teal-waters dark:text-glacial-sky flex items-center gap-1.5 text-xs font-bold shadow-sm hover:shadow-md"
                >
                    <svg x-show="darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg x-show="!darkMode" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <span class="hidden xl:inline" x-text="darkMode ? 'Light' : 'Dark'"></span>
                </button>

                <a href="#daftar" class="hidden btn-smooth card-sheen group sm:inline-flex items-center gap-2 bg-teal-waters dark:bg-spring-meadow text-spring-meadow dark:text-teal-waters hover:opacity-95 text-xs sm:text-sm font-extrabold px-5 py-2.5 rounded-xl shadow-sm hover:shadow-md">
                    <span>Daftar Sekarang</span>
                    <svg class="w-4 h-4 transition-transform duration-300 ease-out group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <!-- Mobile Hamburger -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Menu" class="lg:hidden btn-smooth p-2 rounded-xl text-teal-waters dark:text-morning-mist hover:bg-glacial-sky/40 dark:hover:bg-morning-mist/10 border border-teal-waters/20 dark:border-glacial-sky/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" style="display: none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Menu (Mengambang / Absolute - Tidak Mendorong Halaman) -->
        <div
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
            @click.away="mobileMenuOpen = false"
            style="display: none;"
            class="lg:hidden absolute inset-x-3 sm:inset-x-6 top-full mt-2 z-50 max-w-7xl mx-auto liquid-glass rounded-2xl p-3 space-y-1 shadow-xl"
        >
            <template x-for="item in navItems" :key="item.id">
                <a
                    @click="movePill(item.id); mobileMenuOpen = false"
                    :href="'#' + item.id"
                    class="block px-4 py-2.5 rounded-xl text-sm font-bold transition"
                    :class="activeNav === item.id
                        ? 'bg-teal-waters text-spring-meadow dark:bg-spring-meadow dark:text-teal-waters'
                        : 'text-teal-waters dark:text-morning-mist hover:bg-glacial-sky/30 dark:hover:bg-morning-mist/10'"
                    x-text="item.label"
                ></a>
            </template>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FLOATING MOBILE BOTTOM CTA BAR -->
    <div class="sm:hidden fixed bottom-3 inset-x-3 z-40 liquid-glass rounded-2xl px-4 py-3 flex items-center justify-between gap-3">
        <div class="text-xs">
            <span class="block font-bold text-teal-waters dark:text-morning-mist">Akses Masuk Pengunjung</span>
            <span class="text-teal-waters/75 dark:text-spring-meadow font-semibold">Gratis • Terbuka untuk Umum</span>
        </div>
        <a href="#daftar" class="btn-smooth card-sheen bg-teal-waters dark:bg-spring-meadow text-spring-meadow dark:text-teal-waters text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm">
            Daftar →
        </a>
    </div>

    <!-- FOOTER -->
    @include('sections.footer')

    <!-- =========================================================
        TOMBOL HOME / BACK TO TOP (Diam di pojok kanan bawah)
    ========================================================= -->
    <button
        type="button"
        onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
        aria-label="Kembali ke atas"
        title="Kembali ke atas"
        class="fixed bottom-[96px] right-4 sm:bottom-6 sm:right-6 z-30 w-12 h-12 sm:w-[54px] sm:h-[54px] rounded-full bg-teal-waters dark:bg-spring-meadow text-spring-meadow dark:text-teal-waters border-[3px] border-white/90 dark:border-teal-deep shadow-[4px_4px_0px_#16333E] dark:shadow-[4px_4px_0px_#A9E0F1] flex items-center justify-center hover:scale-110 active:scale-95 transition-all duration-200 cursor-pointer"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25A.75.75 0 006 21h4.5v-5.25a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75V21H18a.75.75 0 00.75-.75V9.75"/>
        </svg>
    </button>

    <!-- =========================================================
        MASCOT OJAK (Floating Circle + Draggable & Snap to Edge)
    ========================================================= -->
    <div
        x-data="{
            dragging: false,
            hasMoved: false,
            startX: 0,
            startY: 0,
            posX: 0,
            posY: 0,
            side: 'right',
            init() {
                this.resetPosition();
                window.addEventListener('resize', () => this.keepInBounds(true));
            },
            getSize() {
                return window.innerWidth < 640 ? 64 : 76;
            },
            resetPosition() {
                const isMobile = window.innerWidth < 640;
                const size = this.getSize();
                const margin = isMobile ? 16 : 24;
                this.posX = window.innerWidth - size - margin;
                // Posisi awal tepat di atas tombol Home
                this.posY = window.innerHeight - size - (isMobile ? 156 : 92);
                this.side = 'right';
            },
            keepInBounds(snap = false) {
                const isMobile = window.innerWidth < 640;
                const size = this.getSize();
                const margin = isMobile ? 12 : 20;
                const maxX = window.innerWidth - size - margin;
                // Batas atas otomatis di bawah navbar
                const minY = isMobile ? 96 : 104;
                const maxY = window.innerHeight - size - (isMobile ? 84 : 16);

                this.posX = Math.max(margin, Math.min(this.posX, maxX));
                this.posY = Math.max(minY, Math.min(this.posY, maxY));

                if (snap) {
                    const centerX = this.posX + size / 2;
                    if (centerX < window.innerWidth / 2) {
                        this.posX = margin;
                        this.side = 'left';
                    } else {
                        this.posX = maxX;
                        this.side = 'right';
                    }
                }
            },
            onStart(e) {
                this.dragging = true;
                this.hasMoved = false;
                this.startX = e.clientX - this.posX;
                this.startY = e.clientY - this.posY;
                e.currentTarget.setPointerCapture(e.pointerId);
            },
            onMove(e) {
                if (!this.dragging) return;
                const nextX = e.clientX - this.startX;
                const nextY = e.clientY - this.startY;
                if (Math.abs(nextX - this.posX) > 4 || Math.abs(nextY - this.posY) > 4) {
                    this.hasMoved = true;
                }
                this.posX = nextX;
                this.posY = nextY;
                this.keepInBounds(false);
            },
            onEnd() {
                this.dragging = false;
                this.keepInBounds(true);
            },
            onClickLink(e) {
                if (this.hasMoved) {
                    e.preventDefault();
                }
            }
        }"
        :style="`left: ${posX}px; top: ${posY}px;`"
        :class="dragging ? '' : 'transition-[left,top] duration-300 ease-out'"
        class="fixed z-40 group touch-none select-none"
    >
        <a
            href="https://www.instagram.com/dutapnj/"
            target="_blank"
            rel="noopener noreferrer"
            title="Bingung? Tanya Ojak Aja! (Instagram Duta PNJ)"
            draggable="false"
            @pointerdown="onStart($event)"
            @pointermove="onMove($event)"
            @pointerup="onEnd()"
            @pointercancel="onEnd()"
            @click="onClickLink($event)"
            class="relative flex items-center cursor-grab active:cursor-grabbing"
        >
            <!-- Speech Bubble (Otomatis pindah sisi kiri/kanan sesuai posisi Ojak) -->
            <div
                :class="side === 'left'
                    ? 'left-full ml-3.5 -translate-x-3'
                    : 'right-full mr-3.5 translate-x-3'"
                class="hidden sm:block pointer-events-none opacity-0 scale-95 group-hover:opacity-100 group-hover:translate-x-0 group-hover:scale-100 transition-all duration-300 ease-out absolute bg-white dark:bg-teal-deep text-teal-waters dark:text-morning-mist border-2 border-teal-waters dark:border-glacial-sky rounded-2xl px-4 py-2.5 whitespace-nowrap shadow-[4px_4px_0px_#204654] dark:shadow-[4px_4px_0px_#A9E0F1]"
            >
                <span class="font-extrabold text-xs sm:text-sm tracking-tight">
                    Bingung? Tanya Ojak Aja!
                </span>
                <!-- Ekor segitiga otomatis ikut sisi -->
                <span
                    :class="side === 'left'
                        ? '-left-2 border-b-2 border-l-2'
                        : '-right-2 border-t-2 border-r-2'"
                    class="absolute top-1/2 -translate-y-1/2 w-3.5 h-3.5 bg-white dark:bg-teal-deep border-teal-waters dark:border-glacial-sky rotate-45"
                ></span>
            </div>

            <!-- Lingkaran Mascot Ojak -->
            <div class="relative w-16 h-16 sm:w-[76px] sm:h-[76px] rounded-full bg-glacial-sky dark:bg-teal-waters border-[3px] border-teal-waters dark:border-glacial-sky shadow-[4px_4px_0px_#204654] dark:shadow-[4px_4px_0px_#A9E0F1] overflow-hidden shrink-0 transition-transform duration-300 ease-out group-hover:scale-105 active:scale-95 flex items-center justify-center p-1">
                <img
                    src="{{ asset('images/palaojak2.png') }}"
                    alt="Mascot Ojak PNJ"
                    draggable="false"
                    class="w-full h-full object-contain scale-105 translate-y-0.5 pointer-events-none"
                >
            </div>
        </a>
    </div>

    <!-- INTRO / ONBOARDING OJAK -->
    @include('components.ojak-intro')

</body>
</html>