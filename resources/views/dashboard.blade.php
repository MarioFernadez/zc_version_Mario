<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-xl text-on-surface">{{ __('Dashboard') }}</span>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @livewire('admin.dashboard-stats')

            @if(auth()->user()->role !== 'admin')
                @php
                    $mainStore = auth()->user()->ownedStores()->first();
                @endphp
                @if($mainStore && $mainStore->plan && $mainStore->plan->slug === 'gratis')
                    <div class="bg-surface border-l-4 border-primary border border-outline-variant p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                        <div>
                            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">PLAN GRATUITO ACTIVO</span>
                            <h3 class="font-headline text-xl font-bold text-on-surface mt-1">Tu tienda "{{ $mainStore->name }}" tiene un límite de {{ $mainStore->plan->product_limit }} productos</h3>
                            <p class="font-body text-sm text-on-surface-variant mt-1">Mejora tu plan para publicar más productos y destacar tu comercio en portada.</p>
                        </div>
                        <a href="{{ route('stores.subscription', $mainStore->id) }}" class="px-6 py-3 bg-primary hover:bg-primary-container text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors shrink-0">
                            Mejorar mi Plan →
                        </a>
                    </div>
                @endif
            @endif

            {{-- Summary KPIs --}}
            <div class="grid grid-cols-1 md:grid-cols-3 border-t border-l border-outline-variant">
                <div class="bg-surface border-r border-b border-outline-variant p-6 flex flex-col justify-between gap-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-mono text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">Mis Tiendas</p>
                            <h3 class="font-display text-3xl font-bold text-on-surface mt-1 tabular-nums">{{ Auth::user()->ownedStores()->count() }}</h3>
                        </div>
                        <span class="w-10 h-10 bg-surface-container-low border border-outline-variant flex items-center justify-center text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        </span>
                    </div>
                    <a href="{{ route('stores.index') }}" class="font-label text-xs font-semibold text-primary hover:underline underline-offset-4 uppercase tracking-wider">
                        Gestionar tiendas →
                    </a>
                </div>

                @if(auth()->user()->role !== 'admin')
                    @php
                        $firstStore = auth()->user()->ownedStores()->first();
                        $planName = ($firstStore && $firstStore->plan) ? $firstStore->plan->name : 'Plan Gratuito';
                        $expiry = $firstStore ? $firstStore->subscription_expires_at : null;
                        $isVencido = $expiry && $expiry->isPast();
                        $daysLeft = $expiry ? now()->diffInDays($expiry, false) : null;
                    @endphp
                    <div class="bg-surface border-r border-b border-outline-variant p-6 flex flex-col justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">Plan Actual</p>
                            <h3 class="font-display text-2xl font-bold text-on-surface mt-1">{{ $planName }}</h3>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            @if($firstStore)
                                <span class="font-mono text-[11px] {{ ($daysLeft !== null && $daysLeft < 5) ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                                    @if($expiry)
                                        {{ $isVencido ? 'Vencido hace ' . abs($daysLeft) . ' días' : 'Vence en ' . $daysLeft . ' días' }}
                                    @else
                                        Sin vencimiento
                                    @endif
                                </span>
                                <a href="{{ route('stores.subscription', $firstStore->id) }}" class="font-label text-xs font-semibold text-primary hover:underline underline-offset-4 uppercase tracking-wider">
                                    Gestionar →
                                </a>
                            @else
                                <span class="font-mono text-[11px] text-outline">Crea una tienda primero</span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-surface border-r border-b border-outline-variant p-6 flex flex-col justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">Estado del Directorio</p>
                            <h3 class="font-display text-2xl font-bold text-secondary mt-1">Activo</h3>
                        </div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">Contacto directo vía WhatsApp</p>
                    </div>
                @endif
            </div>

            {{-- Welcome & Main Workspace --}}
            <div class="bg-surface border border-outline-variant">
                <div class="p-6 sm:p-8 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">PANEL DE CONTROL</span>
                        <h2 class="font-display text-2xl font-bold text-on-surface mt-1">Bienvenido, {{ Auth::user()->name }}</h2>
                        <p class="font-body text-sm text-on-surface-variant mt-1">
                            {{ auth()->user()->role === 'admin' ? 'Centro de mando y gestión integral de la plataforma.' : 'Gestiona tus tiendas, lista de precios y perfil comercial.' }}
                        </p>
                    </div>
                    @if(auth()->user()->role !== 'admin')
                        <a href="{{ route('stores.create') }}" class="px-5 py-2.5 bg-primary hover:bg-primary-container text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors self-start sm:self-auto">
                            + Nueva Tienda
                        </a>
                    @endif
                </div>

                <div class="p-6 sm:p-8 bg-surface-container-low space-y-8">
                    @if(auth()->user()->role === 'admin')
                        <div class="grid grid-cols-2 md:grid-cols-6 border-t border-l border-outline-variant">
                            <a href="{{ route('admin.stores') }}" class="bg-surface p-4 border-r border-b border-outline-variant hover:bg-surface-container transition-colors font-label text-xs font-semibold text-on-surface hover:text-primary">Tiendas →</a>
                            <a href="{{ route('admin.carousel') }}" class="bg-surface p-4 border-r border-b border-outline-variant hover:bg-surface-container transition-colors font-label text-xs font-semibold text-on-surface hover:text-primary">Carrusel →</a>
                            <a href="{{ route('admin.categories') }}" class="bg-surface p-4 border-r border-b border-outline-variant hover:bg-surface-container transition-colors font-label text-xs font-semibold text-on-surface hover:text-primary">Categorías →</a>
                            <a href="{{ route('admin.zones') }}" class="bg-surface p-4 border-r border-b border-outline-variant hover:bg-surface-container transition-colors font-label text-xs font-semibold text-on-surface hover:text-primary">Zonas →</a>
                            <a href="{{ route('admin.plans') }}" class="bg-surface p-4 border-r border-b border-outline-variant hover:bg-surface-container transition-colors font-label text-xs font-semibold text-on-surface hover:text-primary">Planes →</a>
                            <a href="{{ route('admin.billing') }}" class="bg-surface p-4 border-r border-b border-outline-variant hover:bg-surface-container transition-colors font-label text-xs font-semibold text-on-surface hover:text-primary">Pagos →</a>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="{{ auth()->user()->role === 'admin' ? 'lg:col-span-1' : 'lg:col-span-3' }}">
                            @if(auth()->user()->role === 'admin')
                                @livewire('admin.featured-stores-manager')
                            @else
                                <div class="bg-surface border border-outline-variant overflow-hidden">
                                    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
                                        <h4 class="font-mono text-xs font-bold text-on-surface uppercase tracking-wider">Mis Tiendas</h4>
                                        <a href="{{ route('stores.index') }}" class="font-label text-xs font-semibold text-primary hover:underline underline-offset-4">Ver todas →</a>
                                    </div>
                                    <div class="divide-y divide-outline-variant">
                                        @forelse(auth()->user()->ownedStores as $myStore)
                                            <a href="{{ route('stores.edit', $myStore->id) }}" class="p-5 flex items-center justify-between hover:bg-surface-container-low transition-colors group gap-4">
                                                <div class="flex items-center gap-4 min-w-0">
                                                    <div class="h-14 w-14 bg-surface-container-low border border-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                                                        @if($myStore->logo)
                                                            <img src="{{ asset('storage/' . $myStore->logo) }}" class="h-full w-full object-contain p-1">
                                                        @else
                                                            <span class="font-display text-lg font-bold text-on-surface">{{ strtoupper(substr($myStore->name, 0, 2)) }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="min-w-0">
                                                        <h5 class="font-title text-base font-semibold text-on-surface group-hover:text-primary transition-colors truncate">{{ $myStore->name }}</h5>
                                                        <div class="flex flex-wrap items-center gap-2 mt-1">
                                                            <span class="font-mono text-[10px] uppercase text-on-surface-variant">{{ $myStore->plan ? $myStore->plan->name : 'Plan Gratuito' }}</span>
                                                            <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 {{ $myStore->status === 'approved' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-primary' }}">
                                                                {{ $myStore->status === 'approved' ? 'Activa' : 'Pendiente' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="font-label text-xs font-semibold text-on-surface group-hover:text-primary shrink-0">Configurar →</span>
                                            </a>
                                        @empty
                                            <div class="p-16 text-center">
                                                <p class="font-body text-sm text-on-surface-variant">Todavía no has creado ninguna tienda.</p>
                                                <a href="{{ route('stores.create') }}" class="mt-5 inline-flex items-center bg-primary hover:bg-primary-container text-on-primary px-6 py-3 rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                                    Crear mi primera tienda →
                                                </a>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if(auth()->user()->role === 'admin')
                        <div class="lg:col-span-2 space-y-6">
                            <div class="bg-inverse-surface text-inverse-on-surface p-8 border border-inverse-surface">
                                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-secondary-container">ADMINISTRACIÓN</span>
                                <h4 class="font-display text-2xl font-bold text-white mt-1 mb-2">Control Total de ZonaCompras</h4>
                                <p class="font-body text-sm text-surface-container-highest mb-6 leading-relaxed">Gestiona tiendas reales y de muestra, suscripciones, banners laterales y catálogo desde un solo lugar.</p>
                                <a href="{{ route('admin.stores') }}" class="inline-block bg-primary hover:bg-primary-container text-on-primary px-6 py-2.5 rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                    Ir a Tiendas →
                                </a>
                            </div>

                            @livewire('admin.activity-log-viewer')
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
