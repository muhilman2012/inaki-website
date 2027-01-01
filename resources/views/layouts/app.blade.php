<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- SEO Meta Tags -->
    <title>{{ $title ?? 'INAKI - Ikatan Nasional Analis Kebijakan' }}</title>
    <meta name="description" content="Wadah berhimpun resmi Analis Kebijakan se-Indonesia untuk akselerasi kualitas regulasi, advokasi tata kelola pemerintahan, dan penguatan ekosistem bukti analitis.">
    <meta name="keywords" content="INAKI, Analis Kebijakan, JFAK, LAN RI, Kebijakan Publik, Policy Brief, KemenPANRB">
    <meta name="author" content="INAKI">

    <!-- Theme Color (Warna Header Browser di HP / Chrome / Safari) -->
    <meta name="theme-color" content="#004ac6">
    <meta name="msapplication-TileColor" content="#004ac6">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- 1. Favicon Standar Browser -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/icons/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/icons/favicon-48x48.png') }}">

    <!-- 2. Apple Touch Icon (iOS / iPhone / iPad) -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/icons/apple-touch-icon.png') }}">

    <!-- 3. Android Chrome / PWA Manifest -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/icons/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/icons/android-chrome-512x512.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- 4. Open Graph / Share Link Preview (WhatsApp, Telegram, Facebook) -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? 'INAKI - Ikatan Nasional Analis Kebijakan' }}">
    <meta property="og:description" content="Wadah berhimpun resmi Analis Kebijakan se-Indonesia mitra strategis LAN RI.">
    <meta property="og:image" content="{{ asset('images/logo-header.png') }}">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <noscript><style>#inaki-preloader{display:none!important;}</style></noscript>
</head>
<body class="bg-background font-body text-on-surface antialiased">
    <!-- Preload Screen dengan Logo INAKI -->
    <div id="inaki-preloader"
         role="status"
         aria-live="polite"
         aria-label="Memuat halaman INAKI"
         class="fixed inset-0 z-[9999] flex flex-col items-center justify-center gap-5 bg-white/95 backdrop-blur-sm transition-opacity duration-500">
        <img src="{{ asset('images/inaki-icon-text.png') }}"
             alt="Logo INAKI"
             fetchpriority="high"
             decoding="sync"
             class="h-20 sm:h-24 w-auto object-contain inaki-preloader-logo">
        <div class="flex flex-col items-center gap-2">
            <div class="w-40 h-1.5 rounded-full bg-slate-200 overflow-hidden">
                <div class="w-1/2 h-full rounded-full bg-gradient-to-r from-[#0B4F6C] via-primary to-[#97BC37] inaki-preloader-bar"></div>
            </div>
            <span class="text-xs font-medium text-slate-500 tracking-wide">Memuat Portal Resmi INAKI...</span>
        </div>
    </div>

    {{-- Header & Navbar --}}
    @include('partials.header')

    {{-- Main Content Slot --}}
    <main class="w-full bg-background">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    @livewireScripts

    <script>
        (function () {
            // 1. Preloader Screen dengan safety timeout agar tidak pernah stuck
            const preloader = document.getElementById('inaki-preloader');
            const startedAt = Date.now();
            let hidden = false;

            function hidePreloader() {
                if (hidden || !preloader) return;
                hidden = true;
                const elapsed = Date.now() - startedAt;
                const delay = Math.max(0, 260 - elapsed);
                setTimeout(() => {
                    preloader.classList.add('opacity-0', 'pointer-events-none');
                    setTimeout(() => preloader.remove(), 520);
                }, delay);
            }

            if (document.readyState === 'complete') {
                hidePreloader();
            } else {
                window.addEventListener('load', hidePreloader, { once: true });
                document.addEventListener('DOMContentLoaded', () => {
                    setTimeout(hidePreloader, 1600);
                }, { once: true });
            }

            // 2. Lazy Loading Fade-In + Shimmer untuk gambar & reveal lembut untuk section
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
                    if (img.complete && img.naturalWidth > 0) return;
                    img.classList.add('inaki-lazy-pending');
                    const markLoaded = () => {
                        img.classList.remove('inaki-lazy-pending');
                        img.classList.add('inaki-lazy-loaded');
                    };
                    img.addEventListener('load', markLoaded, { once: true });
                    img.addEventListener('error', markLoaded, { once: true });
                });

                if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    const sections = document.querySelectorAll('main section');
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { rootMargin: '0px 0px -40px 0px', threshold: 0.05 });

                    sections.forEach((sec, idx) => {
                        if (idx === 0) return; // Section pertama langsung tampil
                        const rect = sec.getBoundingClientRect();
                        if (rect.top < window.innerHeight) return;
                        sec.classList.add('inaki-reveal');
                        observer.observe(sec);
                    });
                }
            });
        })();
    </script>
</body>
</html>