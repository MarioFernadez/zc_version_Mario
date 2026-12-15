<div>
<!-- Desktop Sidebar -->
<div class="relative flex flex-col w-64 h-screen border-r border-outline/30 bg-inverse-surface text-surface-container-highest transition-all duration-200 z-20 shrink-0 hidden lg:flex">
    <!-- Logo -->
    <div class="h-16 flex items-center px-5 border-b border-outline/30 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
            <span class="w-7 h-7 bg-primary text-on-primary flex items-center justify-center font-display text-sm font-bold">Z</span>
            <span class="font-display text-lg font-bold text-white tracking-tight">zona<span class="text-primary-container">compras</span></span>
        </a>
    </div>

    <!-- Scrollable Menu -->
    <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1 custom-scrollbar">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs uppercase tracking-wider {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-semibold text-surface-container-highest/80' }}">
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs uppercase tracking-wider hover:bg-white/5 hover:text-white font-semibold text-surface-container-highest/60">
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            Ver Sitio ↗
        </a>

        @if(auth()->check() && auth()->user()->role === 'admin')
            <div class="mt-6 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-5">Gestión de Ventas</div>

            <a href="{{ route('admin.stores') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.stores') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Tiendas
            </a>
            <a href="{{ route('admin.subscriptions') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.subscriptions') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Suscripciones
            </a>
            <a href="{{ route('admin.plans') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.plans') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                Planes
            </a>
            <a href="{{ route('admin.billing') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.billing') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Métodos de Pago
            </a>

            <div class="mt-6 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-5">Contenido y Diseño</div>

            <a href="{{ route('admin.carousel') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.carousel') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Carrusel Home
            </a>
            <a href="{{ route('admin.sidebar_banners') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.sidebar_banners') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Banners Laterales
            </a>
            <a href="{{ route('admin.pages') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.pages') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Páginas
            </a>
            <a href="{{ route('admin.menus') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.menus') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                Menús
            </a>
            <a href="{{ route('admin.categories') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.categories') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Categorías
            </a>
            <a href="{{ route('admin.master_products') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.master_products') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-5.25v9"/></svg>
                Catálogo Maestro
            </a>
            <a href="{{ route('admin.zones') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.zones') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Zonas/Ciudades
            </a>

            <div class="mt-6 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-5">Sistema</div>

            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.users') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Usuarios
            </a>
            <a href="{{ route('admin.exchange_rates') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.exchange_rates') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Cotizaciones
            </a>
            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs {{ request()->routeIs('admin.settings') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="h-4 w-4 opacity-75 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Configuración
            </a>
        @elseif(auth()->check() && auth()->user()->role !== 'admin')
            <div class="mt-6 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-5">Gestión de Tienda</div>

            <a href="{{ route('stores.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none transition-colors text-xs uppercase tracking-wider {{ request()->routeIs('stores.*') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-semibold' }}">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Mis Tiendas
            </a>
        @endif
    </div>
</div>

<!-- Mobile Sidebar Overlay & Drawer -->
<div x-show="sidebarOpen" style="display: none;" class="lg:hidden relative z-50">
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-inverse-surface/80 backdrop-blur-sm" @click="sidebarOpen = false"></div>

    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-out duration-200 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
         class="fixed inset-y-0 left-0 w-72 bg-inverse-surface text-surface-container-highest shadow-2xl flex flex-col pb-4">

        <div class="px-5 h-16 flex items-center justify-between border-b border-outline/30">
            <span class="font-display text-lg font-bold text-white tracking-tight">zona<span class="text-primary-container">compras</span></span>
            <button @click="sidebarOpen = false" class="text-surface-container-highest/70 hover:text-white p-2">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-3 py-4 space-y-1 custom-scrollbar">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none text-xs uppercase tracking-wider {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5 hover:text-white font-semibold' }}">Dashboard</a>
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-none text-xs uppercase tracking-wider hover:bg-white/5 hover:text-white font-semibold text-surface-container-highest/60">Ver Sitio ↗</a>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="mt-5 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-4">Gestión de Ventas</div>
                <a href="{{ route('admin.stores') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.stores') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Tiendas</a>
                <a href="{{ route('admin.subscriptions') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.subscriptions') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Suscripciones</a>
                <a href="{{ route('admin.plans') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.plans') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Planes</a>
                <a href="{{ route('admin.billing') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.billing') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Métodos de Pago</a>

                <div class="mt-5 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-4">Contenido y Diseño</div>
                <a href="{{ route('admin.carousel') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.carousel') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Carrusel Home</a>
                <a href="{{ route('admin.sidebar_banners') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.sidebar_banners') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Banners Laterales</a>
                <a href="{{ route('admin.pages') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.pages') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Páginas</a>
                <a href="{{ route('admin.menus') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.menus') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Menús</a>
                <a href="{{ route('admin.categories') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.categories') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Categorías</a>
                <a href="{{ route('admin.master_products') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.master_products') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Catálogo Maestro</a>
                <a href="{{ route('admin.zones') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.zones') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Zonas/Ciudades</a>

                <div class="mt-5 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-4">Sistema</div>
                <a href="{{ route('admin.users') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.users') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Usuarios</a>
                <a href="{{ route('admin.exchange_rates') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.exchange_rates') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Cotizaciones</a>
                <a href="{{ route('admin.settings') }}" class="block px-3 py-2.5 text-xs {{ request()->routeIs('admin.settings') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Configuración</a>
            @elseif(auth()->check() && auth()->user()->role !== 'admin')
                <div class="mt-5 mb-2 px-3 font-mono text-[10px] font-bold text-outline uppercase tracking-widest border-t border-outline/20 pt-4">Gestión de Tienda</div>
                <a href="{{ route('stores.index') }}" class="block px-3 py-2.5 text-xs uppercase tracking-wider {{ request()->routeIs('stores.*') ? 'bg-primary text-on-primary font-bold' : 'hover:bg-white/5' }}">Mis Tiendas</a>
            @endif
        </div>
    </div>
</div>
</div>
