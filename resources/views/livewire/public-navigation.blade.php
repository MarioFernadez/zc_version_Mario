<header x-data="{ open: false, exploreOpen: false, mobileCats: false, mobileZones: false }"
        style="padding-top: var(--zc-safe-top, 0px);"
        class="bg-surface border-b border-outline-variant sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Single Clean Row: Logo | Search | Compact Actions --}}
        <div class="flex items-center justify-between py-2.5 lg:py-3.5 gap-4 lg:gap-6">
            {{-- Left: Logo --}}
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                <img src="{{ asset('logo-fullZC.webp') }}" alt="ZonaCompras" class="h-6 md:h-7 w-auto">
            </a>

            {{-- Center: Search Bar (Desktop) --}}
            <div class="hidden md:flex flex-1 max-w-xl relative" x-data="{ showSuggestions: true }">
                <form action="{{ route('home') }}" method="GET" class="w-full flex items-stretch">
                    <label class="flex items-center flex-1 bg-surface-container-low border border-outline-variant rounded-none focus-within:border-on-surface focus-within:bg-surface transition-colors">
                        <span class="sr-only">¿Qué estás buscando hoy?</span>
                        <span class="pl-3.5 text-on-surface-variant flex items-center" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </span>
                        <input type="text"
                               name="search"
                               wire:model.live.debounce.150ms="search"
                               @focus="showSuggestions = true"
                               @click.away="showSuggestions = false"
                               autocomplete="off"
                               placeholder="¿Qué estás buscando hoy? Ej: iPhone, Perfumes, Pizza..."
                               class="w-full bg-transparent border-0 px-3 py-2.5 font-body text-sm text-on-surface placeholder:text-outline focus:ring-0">
                    </label>
                    <button type="submit" class="px-5 py-2.5 bg-on-surface text-surface border border-on-surface border-l-0 rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary hover:border-primary transition-colors shrink-0">
                        Buscar
                    </button>
                </form>

                {{-- Desktop Suggestions --}}
                @if(count($suggestions) > 0)
                    <div x-show="showSuggestions && $wire.search.length > 1"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute top-full left-0 right-0 bg-surface border border-on-surface border-t-0 z-50 overflow-hidden shadow-lg" style="display: none;">
                        @foreach($suggestions as $s)
                            <a href="{{ route('home', ['search' => $s]) }}" class="flex items-center px-4 py-2.5 hover:bg-surface-container-low transition-colors border-b border-outline-variant last:border-b-0 group">
                                <svg class="h-3.5 w-3.5 text-outline mr-3 group-hover:text-primary transition-colors shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                <span class="font-body text-sm text-on-surface group-hover:text-primary transition-colors capitalize">{{ $s }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right: Clean Utility Actions --}}
            <div class="flex items-center gap-2">
                {{-- Explore Dropdown (Categories + Zones + Quick Links) --}}
                <div class="relative hidden lg:block" @click.away="exploreOpen = false">
                    <button type="button"
                            @click="exploreOpen = !exploreOpen"
                            :class="exploreOpen ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface'"
                            class="inline-flex items-center gap-2 px-3.5 py-2.5 border rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                        </svg>
                        <span>Explorar</span>
                        <svg class="h-3.5 w-3.5 transition-transform duration-150" :class="exploreOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Clean Editorial Mega-Menu --}}
                    <div x-show="exploreOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute right-0 mt-2 w-[620px] bg-surface border border-on-surface shadow-2xl z-50"
                         style="display: none;">
                        <div class="grid grid-cols-12">
                            {{-- Column 1: Categories --}}
                            <div class="col-span-7 p-5 border-r border-outline-variant">
                                <div class="flex items-center justify-between pb-3 mb-3 border-b border-outline-variant">
                                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary">Categorías</span>
                                    <a href="{{ route('stores.public_list') }}" class="font-mono text-[11px] uppercase text-on-surface-variant hover:text-primary underline underline-offset-4">Ver todas →</a>
                                </div>
                                <div class="grid grid-cols-2 gap-1 max-h-[300px] overflow-y-auto pr-1">
                                    @foreach($storeCategories as $cat)
                                        <a href="{{ route('stores.public_list', ['category_id' => $cat->id]) }}"
                                           class="flex items-center gap-2 px-2.5 py-2 text-xs font-medium text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                                            @if($cat->icon)
                                                <span class="text-sm leading-none">{{ $cat->icon }}</span>
                                            @endif
                                            <span class="truncate">{{ $cat->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Column 2: Zones & Quick Access --}}
                            <div class="col-span-5 p-5 bg-surface-container-low flex flex-col justify-between">
                                <div>
                                    <div class="pb-3 mb-3 border-b border-outline-variant">
                                        <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface">Zonas de Encarnación</span>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        @foreach($zonesNav as $zone)
                                            <a href="{{ route('stores.public_list', ['zone_id' => $zone->id]) }}"
                                               class="flex items-center justify-between px-2.5 py-2 text-xs font-medium text-on-surface hover:bg-surface hover:text-primary transition-colors">
                                                <span class="truncate">{{ $zone->name }}</span>
                                                <span class="font-mono text-[10px] text-outline">→</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="pt-4 mt-4 border-t border-outline-variant flex flex-col gap-2">
                                    <a href="{{ route('stores.public_list') }}" class="inline-flex items-center justify-between px-3 py-2 bg-on-surface text-surface font-label text-xs font-semibold hover:bg-primary transition-colors">
                                        <span>Directorio de Tiendas</span>
                                        <span>→</span>
                                    </a>
                                    <a href="https://www.youtube.com/@circuitoonline1009" target="_blank" class="inline-flex items-center justify-between px-3 py-2 bg-surface border border-outline-variant text-on-surface font-label text-xs font-semibold hover:border-primary hover:text-primary transition-colors">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="w-2 h-2 bg-primary inline-block"></span>
                                            Transmisión en Vivo
                                        </span>
                                        <span>↗</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Botón App Android (solo visible en móvil web; oculto en PC y dentro de la app Capacitor) --}}
                <a href="{{ route('app.download') }}"
                   x-data="{ show: !(window.Capacitor && typeof window.Capacitor.isNativePlatform === 'function' && window.Capacitor.isNativePlatform()) }"
                   x-show="show"
                   title="Instalar App Android"
                   class="inline-flex lg:hidden items-center gap-1.5 px-3 py-2.5 bg-inverse-surface text-inverse-on-surface rounded-none border border-inverse-surface font-label text-xs font-semibold hover:bg-primary hover:border-primary transition-colors">
                    <svg class="h-4 w-4 text-primary-container" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3" />
                    </svg>
                    <span class="hidden sm:inline">App APK</span>
                </a>

                {{-- Wishlist Icon (solo escritorio; en móvil ya está en la barra inferior) --}}
                <a href="{{ route('wishlist') }}" title="Mis Favoritos" aria-label="Ver favoritos" class="hidden lg:inline-flex relative items-center justify-center w-10 h-10 bg-surface text-on-surface rounded-none border border-outline-variant hover:border-on-surface hover:bg-surface-container-low transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    @if($wishlistCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 bg-primary text-on-primary font-mono text-[10px] font-bold h-5 min-w-[20px] px-1 flex items-center justify-center border border-surface">{{ $wishlistCount }}</span>
                    @endif
                </a>

                {{-- Account / Auth Actions (Desktop) --}}
                @auth
                    <div class="relative hidden lg:block" x-data="{ openUser: false }" @click.away="openUser = false">
                        <button @click="openUser = !openUser" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-surface text-on-surface rounded-none border border-on-surface font-label text-xs font-semibold hover:bg-surface-container-low transition-colors">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span class="max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                        </button>

                        <div x-show="openUser"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="absolute right-0 mt-2 w-56 bg-surface border border-on-surface shadow-xl z-[100]" style="display: none;">
                            <div class="px-4 py-3 bg-surface-container-low border-b border-outline-variant">
                                <p class="font-mono text-[10px] font-bold text-primary uppercase tracking-wider">Mi Cuenta</p>
                                <p class="text-xs font-semibold text-on-surface truncate mt-0.5">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-xs font-semibold text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">Panel Control</a>
                                <a href="{{ route('stores.index') }}" class="block px-4 py-2.5 text-xs font-semibold text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">Mis Tiendas</a>
                                <a href="{{ route('wishlist') }}" class="block px-4 py-2.5 text-xs font-semibold text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">Favoritos ({{ $wishlistCount }})</a>
                                <div class="my-1 border-t border-outline-variant"></div>
                                <form method="POST" action="{{ route('logout') }}" x-data>
                                    @csrf
                                    <button type="submit" @click.prevent="$root.submit();" class="w-full text-left px-4 py-2.5 text-xs font-semibold text-primary hover:bg-surface-container-low transition-colors">Cerrar Sesión</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="hidden lg:inline-flex items-center justify-center px-4 py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-xs font-semibold hover:bg-primary-container transition-colors">
                        Mi Panel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden lg:inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-surface text-on-surface rounded-none border border-on-surface font-label text-xs font-semibold hover:bg-surface-container-low transition-colors">
                        Ingresar
                    </a>
                    <a href="{{ route('register') }}" class="hidden lg:inline-flex items-center justify-center px-4 py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-xs font-semibold hover:bg-primary-container transition-colors">
                        Registrar mi tienda
                    </a>
                @endauth

                {{-- Hamburger Mobile --}}
                <button @click="open = !open" aria-label="Abrir menú" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Search Bar + Búsquedas Recientes --}}
        <div class="md:hidden pb-2.5 relative"
             x-data="{
                showSuggestions: false,
                recent: JSON.parse(localStorage.getItem('zc_recent_searches') || '[]'),
                saveSearch(term) {
                    const clean = (term || '').trim();
                    if (clean.length < 2) return;
                    this.recent = [clean, ...this.recent.filter(i => i.toLowerCase() !== clean.toLowerCase())].slice(0, 5);
                    localStorage.setItem('zc_recent_searches', JSON.stringify(this.recent));
                },
                clearRecent() {
                    this.recent = [];
                    localStorage.removeItem('zc_recent_searches');
                }
             }"
             @click.away="showSuggestions = false">
            <form action="{{ route('home') }}" method="GET" @submit="saveSearch($wire.search)" class="w-full flex items-stretch rounded-lg overflow-hidden border border-outline-variant focus-within:border-on-surface bg-surface-container-low">
                <input type="text"
                       name="search"
                       wire:model.live.debounce.150ms="search"
                       @focus="showSuggestions = true"
                       autocomplete="off"
                       placeholder="Buscar productos o tiendas..."
                       class="flex-1 bg-transparent border-0 px-3.5 py-2.5 text-xs font-body text-on-surface placeholder:text-outline focus:ring-0">
                <button type="submit" class="px-4 py-2.5 bg-on-surface text-surface font-label text-xs font-semibold uppercase tracking-wider shrink-0">
                    Buscar
                </button>
            </form>

            {{-- Búsquedas recientes cuando el campo está vacío --}}
            <div x-show="showSuggestions && ($wire.search || '').length < 2 && recent.length > 0"
                 x-cloak
                 class="absolute top-full left-0 right-0 bg-surface border border-on-surface border-t-0 z-50 overflow-hidden shadow-lg">
                <div class="px-3.5 py-2 bg-surface-container-low border-b border-outline-variant flex items-center justify-between">
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Búsquedas recientes</span>
                    <button type="button" @click="clearRecent()" class="font-mono text-[10px] font-bold uppercase text-primary">Limpiar</button>
                </div>
                <template x-for="item in recent" :key="item">
                    <a :href="'{{ route('home') }}?search=' + encodeURIComponent(item)"
                       class="flex items-center gap-2.5 px-3.5 py-2.5 hover:bg-surface-container-low border-b border-outline-variant last:border-b-0">
                        <svg class="h-3.5 w-3.5 text-outline shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span class="text-xs font-body text-on-surface" x-text="item"></span>
                    </a>
                </template>
            </div>

            @if(count($suggestions) > 0)
                <div x-show="showSuggestions && $wire.search.length > 1"
                     class="absolute top-full left-0 right-0 bg-surface border border-on-surface border-t-0 z-50 overflow-hidden shadow-lg" style="display: none;">
                    @foreach($suggestions as $s)
                        <a href="{{ route('home', ['search' => $s]) }}" @click="saveSearch(@js($s))" class="flex items-center px-3.5 py-2.5 hover:bg-surface-container-low border-b border-outline-variant last:border-b-0">
                            <span class="text-xs font-body text-on-surface capitalize">{{ $s }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Mobile Menu Drawer --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="lg:hidden bg-surface border-t border-outline-variant px-4 py-5 space-y-4 shadow-xl relative z-40 max-h-[80vh] overflow-y-auto" style="display: none;">

        {{-- Categories Accordion --}}
        <div class="border border-outline-variant">
            <button type="button" @click="mobileCats = !mobileCats" class="w-full flex items-center justify-between px-4 py-3 bg-surface-container-low font-mono text-xs font-bold uppercase tracking-wider text-on-surface">
                <span>Categorías ({{ $storeCategories->count() }})</span>
                <span x-text="mobileCats ? '−' : '+'"></span>
            </button>
            <div x-show="mobileCats" class="grid grid-cols-2 gap-px bg-outline-variant border-t border-outline-variant" style="display: none;">
                @foreach($storeCategories as $cat)
                    <a href="{{ route('stores.public_list', ['category_id' => $cat->id]) }}" class="bg-surface px-3 py-2.5 text-xs font-medium text-on-surface hover:bg-surface-container-low hover:text-primary flex items-center gap-1.5">
                        @if($cat->icon) <span>{{ $cat->icon }}</span> @endif
                        <span class="truncate">{{ $cat->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Zones Accordion --}}
        <div class="border border-outline-variant">
            <button type="button" @click="mobileZones = !mobileZones" class="w-full flex items-center justify-between px-4 py-3 bg-surface-container-low font-mono text-xs font-bold uppercase tracking-wider text-on-surface">
                <span>Zonas de Encarnación ({{ $zonesNav->count() }})</span>
                <span x-text="mobileZones ? '−' : '+'"></span>
            </button>
            <div x-show="mobileZones" class="divide-y divide-outline-variant border-t border-outline-variant" style="display: none;">
                @foreach($zonesNav as $zone)
                    <a href="{{ route('stores.public_list', ['zone_id' => $zone->id]) }}" class="flex items-center justify-between bg-surface px-4 py-2.5 text-xs font-medium text-on-surface hover:bg-surface-container-low hover:text-primary">
                        <span>{{ $zone->name }}</span>
                        <span class="font-mono text-[10px] text-outline">→</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Direct Links --}}
        <div class="divide-y divide-outline-variant border border-outline-variant">
            <a href="{{ route('stores.public_list') }}" class="flex items-center justify-between px-4 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container-low">
                <span>Directorio de Tiendas</span>
                <span class="font-mono text-xs text-outline">→</span>
            </a>
            <a href="https://www.youtube.com/@circuitoonline1009" target="_blank" class="flex items-center justify-between px-4 py-3 text-sm font-semibold text-primary hover:bg-surface-container-low">
                <span>Transmisión en Vivo</span>
                <span class="font-mono text-xs">↗</span>
            </a>
            <a href="{{ route('wishlist') }}" class="flex items-center justify-between px-4 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container-low">
                <span>Mis Favoritos</span>
                <span class="font-mono text-xs text-primary font-bold">{{ $wishlistCount }}</span>
            </a>
        </div>

        {{-- Auth CTAs --}}
        <div class="grid grid-cols-2 gap-3 pt-2">
            @auth
                <a href="{{ route('dashboard') }}" class="col-span-2 text-center bg-primary text-on-primary px-4 py-3 font-label text-xs font-semibold uppercase tracking-wider">Mi Panel</a>
            @else
                <a href="{{ route('login') }}" class="text-center bg-surface border border-on-surface text-on-surface px-4 py-3 font-label text-xs font-semibold uppercase tracking-wider">Ingresar</a>
                <a href="{{ route('register') }}" class="text-center bg-primary text-on-primary px-4 py-3 font-label text-xs font-semibold uppercase tracking-wider">Registrar tienda</a>
            @endauth
        </div>
    </div>
</header>
