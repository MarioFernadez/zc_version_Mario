<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#111827">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.png') }}" type="image/x-icon">

        {{-- SEO Meta Tags --}}
        <meta name="description" content="@yield('meta_description', $globalSettings['site_description'] ?? 'Zonacompras')">
        <title>@yield('meta_title', $globalSettings['site_name'] ?? config('app.name', 'Laravel'))</title>
        <link rel="canonical" href="{{ url()->current() }}" />

        {{-- Open Graph / Social Sharing --}}
        <meta property="og:site_name" content="{{ $globalSettings['site_name'] ?? 'Zonacompras' }}">
        <meta property="og:title" content="@yield('meta_title', $globalSettings['site_name'] ?? 'Zonacompras')">
        <meta property="og:description" content="@yield('meta_description', $globalSettings['site_description'] ?? 'Tu marketplace local')">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:image" content="{{ asset('logo-fullZC.webp') }}">
        <meta property="og:image:alt" content="ZonaCompras Logo">

        <!-- Fonts (code.html Editorial System) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
        @stack('head')
        <style>
            :root { --zc-safe-top: env(safe-area-inset-top, 0px); }
            .no-scrollbar::-webkit-scrollbar { display: none; }
            .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
    </head>
    <body style="padding-top: 0 !important;" class="bg-surface text-on-surface font-body antialiased selection:bg-primary selection:text-on-primary">
        <!-- Top Announcement Bar (solo tablet/PC; en móvil/app mantiene el header limpio) -->
        @if(($globalSettings['top_message_active'] ?? 'off') === 'on')
        <div x-data="{ show: true }" x-show="show" class="hidden md:block bg-inverse-surface text-inverse-on-surface border-b border-outline-variant relative z-[60]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center justify-between gap-4">
                {{-- Social Links (Desktop Left) --}}
                <div class="hidden lg:flex items-center space-x-4 shrink-0">
                    @if($globalSettings['instagram_url'] ?? false)
                        <a href="{{ $globalSettings['instagram_url'] }}" target="_blank" class="inline-flex items-center gap-1.5 font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface/80 hover:text-primary-container transition-colors">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            <span>Instagram</span>
                        </a>
                    @endif
                    @if($globalSettings['facebook_url'] ?? false)
                        <a href="{{ $globalSettings['facebook_url'] }}" target="_blank" class="text-inverse-on-surface/70 hover:text-primary-container transition-colors" aria-label="Facebook">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                        </a>
                    @endif
                    @if($globalSettings['tiktok_url'] ?? false)
                        <a href="{{ $globalSettings['tiktok_url'] }}" target="_blank" class="text-inverse-on-surface/70 hover:text-primary-container transition-colors" aria-label="TikTok">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 448 512"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.32h0q2.55,16.27,11.39,30.38a123.39,123.39,0,0,0,22.69,27.1,121.3,121.3,0,0,0,31.7,21,122.5,122.5,0,0,0,45.13,10.61h10Z"/></svg>
                        </a>
                    @endif
                </div>

                <p class="font-mono text-[11px] uppercase tracking-wider text-center text-inverse-on-surface truncate flex-1">
                    {{ $globalSettings['top_message_text'] ?? 'Bienvenidos a ZonaCompras' }}
                </p>

                <button @click="show = false" aria-label="Cerrar aviso" class="text-inverse-on-surface/60 hover:text-primary-container transition-colors cursor-pointer shrink-0">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
        @endif

        <div class="font-body text-on-surface antialiased min-h-screen flex flex-col pb-16 lg:pb-0">
            @livewire('public-navigation')

            @unless(request()->routeIs('app.download'))
                <x-app-install-banner />
            @endunless
            
            <main class="flex-grow">
                {{ $slot }}
            </main>

            <x-public-footer />
        </div>

        <x-mobile-bottom-nav />
        <x-cookie-consent />
        <x-toast-notifications />

        @livewireScripts
        <script>
            // Respaldo de margen superior en Android Edge-to-Edge + Botón Atrás inteligente + Pull-to-Refresh
            (function () {
                const isNative = !!(window.Capacitor && typeof window.Capacitor.isNativePlatform === 'function' && window.Capacitor.isNativePlatform());

                if (isNative) {
                    // Como body tiene padding-top: 0, el <header sticky> absorbe una sola vez el safe-area-inset-top
                    // (sin hueco doble arriba y sin chocar con reloj/notificaciones/batería al hacer scroll).
                    const probe = document.createElement('div');
                    probe.style.paddingTop = 'env(safe-area-inset-top, 0px)';
                    document.body.appendChild(probe);
                    const detectedTop = parseFloat(getComputedStyle(probe).paddingTop) || 0;
                    probe.remove();
                    if (detectedTop < 20) {
                        document.documentElement.style.setProperty('--zc-safe-top', '28px');
                    }

                    // Botón Atrás inteligente de Android (@capacitor/app)
                    const capApp = window.Capacitor?.Plugins?.App;
                    if (capApp && typeof capApp.addListener === 'function') {
                        let lastBackPress = 0;
                        capApp.addListener('backButton', function ({ canGoBack }) {
                            const isHome = window.location.pathname === '/' || window.location.pathname === '';
                            if (!isHome && (canGoBack || window.history.length > 1)) {
                                window.history.back();
                                return;
                            }
                            const now = Date.now();
                            if (now - lastBackPress < 2000) {
                                capApp.exitApp();
                            } else {
                                lastBackPress = now;
                                window.dispatchEvent(new CustomEvent('zc-toast', {
                                    detail: { message: 'Presiona Atrás de nuevo para salir' }
                                }));
                            }
                        });
                    }
                }

                // Pull-to-Refresh ligero en móviles al deslizar hacia abajo desde el tope
                let ptrStartY = 0;
                let ptrArmed = false;
                let ptrPill = null;

                document.addEventListener('touchstart', function (e) {
                    if (window.scrollY === 0 && e.touches.length === 1) {
                        ptrStartY = e.touches[0].clientY;
                        ptrArmed = true;
                    }
                }, { passive: true });

                document.addEventListener('touchmove', function (e) {
                    if (!ptrArmed || window.scrollY > 0) return;
                    const dy = e.touches[0].clientY - ptrStartY;
                    if (dy > 75 && !ptrPill) {
                        ptrPill = document.createElement('div');
                        ptrPill.textContent = 'Suelta para actualizar...';
                        ptrPill.className = 'fixed top-12 left-1/2 -translate-x-1/2 z-[150] px-4 py-1.5 bg-inverse-surface text-inverse-on-surface font-mono text-[11px] uppercase tracking-wider shadow-lg border border-outline';
                        document.body.appendChild(ptrPill);
                    }
                }, { passive: true });

                document.addEventListener('touchend', function () {
                    if (ptrPill) {
                        ptrPill.textContent = 'Actualizando...';
                        window.location.reload();
                    }
                    ptrArmed = false;
                }, { passive: true });
            })();

            // Garantiza que enlaces externos (WhatsApp, Google Maps, pasarelas) salgan del WebView en Capacitor/Android
            document.addEventListener('click', function (event) {
                const anchor = event.target.closest('a[href]');
                if (!anchor) return;
                const href = anchor.getAttribute('href') || '';
                if (/^(https?:\/\/)/i.test(href)) {
                    try {
                        const url = new URL(href, window.location.origin);
                        if (url.hostname !== window.location.hostname) {
                            anchor.setAttribute('target', '_blank');
                            anchor.setAttribute('rel', 'noopener noreferrer');
                        }
                    } catch (_) {}
                }
            }, true);
        </script>
    </body>
</html>
