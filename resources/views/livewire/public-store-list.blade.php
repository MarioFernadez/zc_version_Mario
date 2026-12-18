<div class="min-h-screen bg-surface text-on-surface">
    {{-- Editorial Header (compacto en móvil para ver tiendas sin hacer scroll) --}}
    <div class="bg-surface border-b border-outline-variant py-5 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-3 sm:gap-6">
            <div class="flex flex-col gap-1 sm:gap-2">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-primary"></span>
                        <span class="font-mono text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">DIRECTORIO COMERCIAL</span>
                    </div>
                    <span class="md:hidden font-mono text-[11px] font-bold text-on-surface bg-surface-container-low border border-outline-variant rounded-md px-2 py-0.5 tabular-nums">
                        {{ $stores->total() }} {{ $stores->total() === 1 ? 'tienda' : 'tiendas' }}
                    </span>
                </div>
                <h1 class="font-display text-2xl sm:text-3xl md:text-5xl font-bold tracking-tight text-on-surface">
                    Directorio de <span class="text-primary">Tiendas</span>
                </h1>
                <p class="hidden sm:block font-body text-sm sm:text-base text-on-surface-variant max-w-2xl">
                    Explora los comercios de Encarnación clasificados por categoría y zona. Compará precios y contactá directo por WhatsApp.
                </p>
            </div>
            <div class="hidden md:block font-mono text-xs uppercase tracking-wider text-on-surface-variant md:border-l border-outline-variant md:pl-6 shrink-0">
                <span class="font-display text-2xl font-bold text-on-surface block tabular-nums">{{ $stores->total() }}</span>
                <span>{{ $stores->total() === 1 ? 'Comercio encontrado' : 'Comercios encontrados' }}</span>
            </div>
        </div>
    </div>

    {{-- Clean Editorial Filter Bar (Categoría y Zona en 2 columnas en móvil) --}}
    <div class="bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 sm:py-5">
            <div class="grid grid-cols-2 md:grid-cols-12 gap-2.5 sm:gap-3">
                <div class="col-span-2 md:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar tienda por nombre..." class="block w-full pl-10 pr-4 py-2 sm:py-2.5 bg-surface border border-outline-variant rounded-lg sm:rounded-none text-xs sm:text-sm font-body text-on-surface placeholder:text-outline focus:border-on-surface focus:ring-0 transition-colors">
                </div>

                <div class="col-span-1 md:col-span-3">
                    <select wire:model.live="category_id" class="w-full bg-surface border border-outline-variant rounded-lg sm:rounded-none py-2 sm:py-2.5 px-2.5 sm:px-3.5 text-xs sm:text-sm font-body text-on-surface focus:border-on-surface focus:ring-0 transition-colors">
                        <option value="">Categorías</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-span-1 md:col-span-3">
                    <select wire:model.live="zone_id" class="w-full bg-surface border border-outline-variant rounded-lg sm:rounded-none py-2 sm:py-2.5 px-2.5 sm:px-3.5 text-xs sm:text-sm font-body text-on-surface focus:border-on-surface focus:ring-0 transition-colors">
                        <option value="">Zonas</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($search || $category_id || $zone_id)
                <div class="mt-3 flex items-center justify-between pt-3 border-t border-outline-variant">
                    <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">Filtros activos</span>
                    <button wire:click="$set('search', ''); $set('category_id', ''); $set('zone_id', '')" type="button" class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary hover:underline underline-offset-4">
                        Limpiar filtros ×
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
        @if($stores->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 items-stretch">
                @foreach($stores as $store)
                    <a href="{{ route('stores.public', $store->slug) }}"
                       class="group h-full bg-surface border border-outline-variant rounded-xl sm:rounded-none flex flex-col justify-between hover:border-on-surface active:scale-[0.99] transition">
                        <div class="p-3.5 sm:p-6 flex flex-row sm:flex-col items-center sm:items-stretch gap-3.5 sm:gap-4">
                            {{-- Logo + badges --}}
                            <div class="flex items-start justify-between gap-4 shrink-0">
                                <x-store-logo :store="$store" class="w-14 h-14 sm:w-16 sm:h-16" text="text-lg sm:text-xl" />
                                <div class="hidden sm:flex flex-wrap justify-end gap-1.5">
                                    @if($store->is_featured)
                                        <span class="px-2 py-0.5 bg-primary text-on-primary font-mono text-[10px] font-bold uppercase tracking-wider">DESTACADA</span>
                                    @endif
                                    @if($store->is_demo)
                                        <span class="px-2 py-0.5 bg-surface-container text-on-surface-variant border border-outline-variant font-mono text-[10px] uppercase tracking-wider">MUESTRA</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Nombre, rubro y descripción --}}
                            <div class="flex flex-col gap-0.5 sm:gap-1 min-w-0 flex-1">
                                <span class="font-mono text-[10px] sm:text-[11px] uppercase tracking-wider text-primary truncate">
                                    {{ $store->category->name ?? 'Comercio' }}
                                </span>
                                <h3 class="font-title text-[15px] sm:text-lg font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-2 sm:line-clamp-1 leading-snug">
                                    {{ $store->name }}
                                </h3>
                                <div class="flex sm:hidden items-center gap-1.5 mt-0.5">
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant truncate">{{ $store->zone->name ?? 'Encarnación' }}</span>
                                    @if($store->is_featured)
                                        <span class="px-1.5 py-px bg-primary text-on-primary rounded font-mono text-[9px] font-bold uppercase">Destacada</span>
                                    @endif
                                </div>
                                <p class="hidden sm:block font-body text-sm text-on-surface-variant line-clamp-2 leading-relaxed mt-1">
                                    {{ $store->description ?: 'Explora nuestro catálogo de productos y precios actualizados.' }}
                                </p>
                            </div>

                            <svg class="sm:hidden h-4 w-4 text-on-surface-variant shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </div>

                        {{-- Footer Strip (solo PC) --}}
                        <div class="hidden sm:flex px-6 py-3.5 bg-surface-container-low border-t border-outline-variant items-center justify-between gap-3">
                            <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant truncate">
                                {{ $store->zone->name ?? 'Encarnación' }}
                            </span>
                            <span class="font-label text-xs font-semibold text-on-surface group-hover:text-primary underline underline-offset-4 shrink-0">
                                Ver tienda →
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-12">
                {{ $stores->links() }}
            </div>
        @else
            <div class="text-center py-16 sm:py-24 px-6 bg-surface-container-low border border-outline-variant rounded-xl sm:rounded-none">
                <h3 class="font-headline text-xl sm:text-2xl font-bold text-on-surface">No se encontraron tiendas</h3>
                <p class="mt-2 font-body text-sm text-on-surface-variant">Prueba ajustando los filtros o buscando con otro nombre.</p>
                <button wire:click="$set('search', ''); $set('category_id', ''); $set('zone_id', '')" class="mt-6 bg-primary text-on-primary px-6 py-2.5 rounded-lg sm:rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                    Ver todas las tiendas
                </button>
            </div>
        @endif
    </div>
</div>
