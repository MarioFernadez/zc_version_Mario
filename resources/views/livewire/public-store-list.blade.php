<div class="min-h-screen bg-surface text-on-surface">
    {{-- Editorial Header --}}
    <div class="bg-surface border-b border-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <span class="inline-block w-2 h-2 bg-primary"></span>
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">ENCARNACIÓN, PARAGUAY · DIRECTORIO COMERCIAL</span>
                </div>
                <h1 class="font-display text-3xl md:text-5xl font-bold tracking-tight text-on-surface">
                    Directorio de <span class="text-primary">Tiendas</span>
                </h1>
                <p class="font-body text-base text-on-surface-variant max-w-2xl">
                    Explora los comercios de Encarnación clasificados por categoría y zona. Compará precios y contactá directo por WhatsApp.
                </p>
            </div>
            <div class="font-mono text-xs uppercase tracking-wider text-on-surface-variant border-t md:border-t-0 md:border-l border-outline-variant pt-4 md:pt-0 md:pl-6 shrink-0">
                <span class="font-display text-2xl font-bold text-on-surface block tabular-nums">{{ $stores->total() }}</span>
                <span>{{ $stores->total() === 1 ? 'Comercio encontrado' : 'Comercios encontrados' }}</span>
            </div>
        </div>
    </div>

    {{-- Clean Editorial Filter Bar --}}
    <div class="bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar tienda por nombre..." class="block w-full pl-10 pr-4 py-2.5 bg-surface border border-outline-variant rounded-none text-sm font-body text-on-surface placeholder:text-outline focus:border-on-surface focus:ring-0 transition-colors">
                </div>

                <div class="md:col-span-3">
                    <select wire:model.live="category_id" class="w-full bg-surface border border-outline-variant rounded-none py-2.5 px-3.5 text-sm font-body text-on-surface focus:border-on-surface focus:ring-0 transition-colors">
                        <option value="">Todas las Categorías</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->icon ? $cat->icon . ' ' : '' }}{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <select wire:model.live="zone_id" class="w-full bg-surface border border-outline-variant rounded-none py-2.5 px-3.5 text-sm font-body text-on-surface focus:border-on-surface focus:ring-0 transition-colors">
                        <option value="">Todas las Zonas</option>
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($stores->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach($stores as $store)
                    <a href="{{ route('stores.public', $store->slug) }}"
                       class="group h-full bg-surface border border-outline-variant rounded-none flex flex-col justify-between hover:border-on-surface transition-colors">
                        <div class="p-6 flex flex-col gap-4">
                            {{-- Top Row: Square Logo + Badges --}}
                            <div class="flex items-start justify-between gap-4">
                                <div class="w-16 h-16 bg-surface-container-low border border-outline-variant flex items-center justify-center shrink-0 overflow-hidden">
                                    @if($store->logo)
                                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" class="w-full h-full object-contain p-1.5">
                                    @else
                                        <span class="font-display text-2xl font-bold text-on-surface">{{ strtoupper(substr($store->name, 0, 2)) }}</span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap justify-end gap-1.5">
                                    @if($store->is_featured)
                                        <span class="px-2 py-0.5 bg-primary text-on-primary font-mono text-[10px] font-bold uppercase tracking-wider">
                                            DESTACADA
                                        </span>
                                    @endif
                                    @if($store->is_demo)
                                        <span class="px-2 py-0.5 bg-surface-container text-on-surface-variant border border-outline-variant font-mono text-[10px] uppercase tracking-wider">
                                            MUESTRA
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Store Name & Category --}}
                            <div class="flex flex-col gap-1">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-primary">
                                    {{ $store->category->name ?? 'Comercio' }}
                                </span>
                                <h3 class="font-title text-lg font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-1">
                                    {{ $store->name }}
                                </h3>
                                <p class="font-body text-sm text-on-surface-variant line-clamp-2 leading-relaxed mt-1">
                                    {{ $store->description ?: 'Explora nuestro catálogo de productos y precios actualizados.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Footer Strip --}}
                        <div class="px-6 py-3.5 bg-surface-container-low border-t border-outline-variant flex items-center justify-between gap-3">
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
            <div class="text-center py-24 bg-surface-container-low border border-outline-variant">
                <h3 class="font-headline text-2xl font-bold text-on-surface">No se encontraron tiendas</h3>
                <p class="mt-2 font-body text-sm text-on-surface-variant">Prueba ajustando los filtros o buscando con otro nombre.</p>
                <button wire:click="$set('search', ''); $set('category_id', ''); $set('zone_id', '')" class="mt-6 bg-primary text-on-primary px-6 py-2.5 rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                    Ver todas las tiendas
                </button>
            </div>
        @endif
    </div>
</div>
