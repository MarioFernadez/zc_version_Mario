<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#111827">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.png') }}" type="image/x-icon">

        <title>{{ $globalSettings['site_name'] ?? config('app.name', 'Laravel') }}</title>

        <!-- Fonts (Editorial System) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
        <style>
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #374151; }
        </style>
    </head>
    <body class="font-body antialiased text-on-surface bg-surface-container-low flex h-screen overflow-hidden text-sm selection:bg-primary selection:text-on-primary" x-data="{ sidebarOpen: false }">
        <x-banner />

        <!-- Sidebar Navigation -->
        @livewire('navigation-menu')

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Header -->
            <header class="bg-surface border-b border-outline-variant h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-10 shrink-0">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-on-surface-variant hover:text-on-surface focus:outline-none lg:hidden mr-4 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    @if (isset($header))
                        <div class="font-display font-bold text-xl text-on-surface hidden sm:block">
                            {{ $header }}
                        </div>
                    @endif
                </div>

                <!-- Right Side Topbar -->
                <div class="flex items-center space-x-4">
                    @if(auth()->check() && auth()->user()->role !== 'admin')
                    <div class="hidden sm:block">
                        @livewire('store-selector', ['currentStoreId' => request()->route('store')?->id ?? request()->route('store')])
                    </div>
                    @endif

                    <!-- User Menu / Profile -->
                    <div class="relative" x-data="{ open: false }" @click.away="open = false" @close.stop="open = false">
                        <div @click="open = ! open" class="flex items-center cursor-pointer gap-2">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <span class="hidden md:block text-xs font-semibold text-on-surface">{{ Auth::user()->name }}</span>
                                <button class="flex text-sm border border-outline-variant hover:border-on-surface focus:outline-none transition">
                                    <img class="h-8 w-8 object-cover bg-surface" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <button type="button" class="inline-flex items-center gap-2 px-3.5 py-2 border border-outline-variant hover:border-on-surface text-xs font-semibold text-on-surface bg-surface rounded-none transition-colors">
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="absolute right-0 mt-2 w-48 rounded-none shadow-xl py-1 bg-surface border border-on-surface z-50 overflow-hidden" style="display: none;">
                            <div class="block px-4 py-2 font-mono text-[10px] text-primary font-bold uppercase tracking-wider bg-surface-container-low border-b border-outline-variant">{{ __('Gestionar Cuenta') }}</div>
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2.5 text-xs font-semibold text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">{{ __('Mi Perfil') }}</a>
                            <div class="border-t border-outline-variant"></div>
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2.5 text-xs font-semibold text-primary hover:bg-surface-container-low transition-colors" @click.prevent="$root.submit();">
                                    {{ __('Cerrar Sesión') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-surface-container-low relative">
                @if (isset($header))
                    <div class="bg-surface border-b border-outline-variant px-4 py-4 sm:hidden mb-4">
                        <div class="font-display font-bold text-lg text-on-surface">
                            {{ $header }}
                        </div>
                    </div>
                @endif
                <div class="min-h-full">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @stack('modals')
        @livewireScripts
        <script>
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
