{{-- Barra de navegación inferior fija en móviles (experiencia tipo App Nativa Android/iOS) --}}
@php
    $isHome = request()->routeIs('home');
    $isStores = request()->routeIs('stores.public_list') || request()->routeIs('stores.public');
    $isWishlist = request()->routeIs('wishlist');
    $isAccount = request()->routeIs('profile.show') || request()->routeIs('dashboard') || request()->routeIs('login');
    $wishlistInitialCount = \App\Services\WishlistService::count();
@endphp

<nav aria-label="Navegación móvil"
     class="lg:hidden fixed bottom-0 inset-x-0 z-50 bg-surface/95 backdrop-blur border-t border-outline-variant safe-area-bottom">
    <div class="grid grid-cols-4 h-16">
        {{-- Inicio --}}
        <a href="{{ route('home') }}"
           class="flex flex-col items-center justify-center gap-1 transition-colors {{ $isHome ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
            <svg class="h-5 w-5" fill="{{ $isHome ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
            </svg>
            <span class="font-mono text-[10px] uppercase tracking-wider">Inicio</span>
        </a>

        {{-- Tiendas --}}
        <a href="{{ route('stores.public_list') }}"
           class="flex flex-col items-center justify-center gap-1 transition-colors {{ $isStores ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span class="font-mono text-[10px] uppercase tracking-wider">Tiendas</span>
        </a>

        {{-- Favoritos --}}
        <a href="{{ route('wishlist') }}"
           class="relative flex flex-col items-center justify-center gap-1 transition-colors {{ $isWishlist ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
            <div class="relative">
                <svg class="h-5 w-5" fill="{{ $isWishlist ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
                @if($wishlistInitialCount > 0)
                    <span class="absolute -top-1.5 -right-2.5 bg-primary text-on-primary font-mono text-[9px] font-bold h-4 min-w-[16px] px-1 flex items-center justify-center">
                        {{ $wishlistInitialCount }}
                    </span>
                @endif
            </div>
            <span class="font-mono text-[10px] uppercase tracking-wider">Favoritos</span>
        </a>

        {{-- Cuenta / Perfil --}}
        <a href="{{ auth()->check() ? route('profile.show') : route('login') }}"
           class="flex flex-col items-center justify-center gap-1 transition-colors {{ $isAccount ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span class="font-mono text-[10px] uppercase tracking-wider">{{ auth()->check() ? 'Perfil' : 'Ingresar' }}</span>
        </a>
    </div>
</nav>
