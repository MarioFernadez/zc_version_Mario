<div class="min-h-screen bg-surface text-on-surface">
    @section('meta_title', $store->name . ' - Tienda en ' . ($store->zone->name ?? 'Encarnación') . ' | ZonaCompras')
    @section('meta_description', 'Explora el catálogo de ' . $store->name . '. ' . Str::limit(strip_tags($store->description), 150) . ' Contacto directo por WhatsApp.')

    {{-- Editorial Hero Section (compacto y redondeado en móvil) --}}
    <div class="relative min-h-[220px] sm:min-h-[280px] lg:min-h-[340px] flex items-center overflow-hidden border-b border-outline-variant bg-inverse-surface">
        <div class="absolute inset-0 z-0">
            @if($store->cover_image)
                <img src="{{ asset('storage/' . $store->cover_image) }}" alt="Portada de {{ $store->name }}" class="w-full h-full object-cover">
            @elseif($store->logo && ! $store->is_demo && ! str_contains((string) $store->logo, 'demo-stores/'))
                <img src="{{ asset('storage/' . $store->logo) }}" alt="" aria-hidden="true" class="w-full h-full object-cover scale-110 blur-xl opacity-35">
            @endif
            <div class="absolute inset-0 bg-inverse-surface/80"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 py-6 sm:py-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 lg:gap-8">
                <div class="flex items-start sm:items-center gap-4 sm:gap-5">
                    <x-store-logo :store="$store" class="h-16 w-16 sm:h-20 sm:w-20 lg:h-28 lg:w-28 !rounded-xl sm:!rounded-none border-2 border-white/25" text="text-xl sm:text-3xl" />

                    <div class="text-white min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-1.5 sm:mb-2">
                            <span class="px-2 py-0.5 bg-white/15 text-white rounded sm:rounded-none font-mono text-[10px] font-bold uppercase tracking-wider">{{ $store->category->name ?? 'Comercio' }}</span>
                            @if($store->is_featured)
                                <span class="px-2 py-0.5 bg-primary text-on-primary rounded sm:rounded-none font-mono text-[10px] font-bold uppercase tracking-wider">DESTACADA</span>
                            @endif
                        </div>

                        <h1 class="font-display text-2xl sm:text-3xl lg:text-5xl font-bold tracking-tight text-white leading-tight">{{ $store->name }}</h1>

                        <div class="mt-2 sm:mt-3 space-y-1 text-surface-container-highest font-body text-xs sm:text-sm">
                            <p class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-secondary-container shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                <span class="line-clamp-1">{{ $store->location?->address ?? 'Ubicación disponible abajo' }} — {{ $store->zone->name ?? 'Encarnación' }}</span>
                            </p>
                            @if($store->contact?->whatsapp)
                                <p class="flex items-center gap-2 font-mono text-xs tabular-nums">
                                    <svg class="h-4 w-4 text-secondary-container shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    <span>{{ $store->contact->whatsapp }}</span>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 shrink-0">
                    @if($store->contact?->whatsapp_clean)
                        <a href="https://wa.me/{{ $store->contact->whatsapp_clean }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           wire:click.stop="logWhatsAppClick"
                           class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2.5 px-5 sm:px-7 py-3 sm:py-3.5 bg-secondary hover:bg-on-secondary-container text-on-secondary rounded-lg sm:rounded-none font-label text-xs sm:text-sm font-semibold uppercase tracking-wider transition-colors">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                            <span>WhatsApp</span>
                        </a>
                    @endif
                    <button type="button"
                            onclick="window.zcShare({ title: @js($store->name . ' en ZonaCompras'), text: @js('Mira el catálogo de ' . $store->name . ' en ZonaCompras'), url: window.location.href })"
                            class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-3 sm:py-3.5 bg-white/10 hover:bg-white/20 text-white border border-white/25 rounded-lg sm:rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                        </svg>
                        <span>Compartir</span>
                    </button>
                    <a href="#info-comercio" class="sm:hidden inline-flex items-center justify-center px-3.5 py-3 bg-white/10 text-white border border-white/25 rounded-lg font-label text-xs font-semibold uppercase tracking-wider">
                        Info ↓
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Content Area: Catálogo primero para conversión inmediata, Información y Mapa debajo --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12 flex flex-col gap-8 sm:gap-12">
        <div id="info-comercio" class="order-2 grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            {{-- Left Column: About + Contact --}}
            <div class="lg:col-span-2 bg-surface border border-outline-variant rounded-xl sm:rounded-none p-5 sm:p-6 lg:p-8 flex flex-col justify-between gap-5 sm:gap-6">
                <div>
                    <div class="border-b border-outline-variant pb-4 mb-5">
                        <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">INFORMACIÓN DEL COMERCIO</span>
                        <h2 class="font-headline text-2xl font-bold text-on-surface mt-1">Acerca de nosotros</h2>
                    </div>

                    <p class="font-body text-base text-on-surface-variant leading-relaxed">
                        {{ $store->description ?: 'Bienvenidos a nuestra tienda oficial en ZonaCompras. Estamos para brindarte la mejor atención y los mejores productos.' }}
                    </p>
                </div>

                <div class="pt-6 border-t border-outline-variant space-y-4">
                    @if($store->contact?->contact_email)
                        <div class="flex items-center gap-3 text-sm font-body text-on-surface">
                            <span class="font-mono text-[10px] uppercase tracking-wider text-outline w-20">Correo</span>
                            <span class="font-medium">{{ $store->contact->contact_email }}</span>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-2 pt-2">
                        @if($store->contact?->website)
                            <a href="{{ $store->contact->website }}" target="_blank" class="px-4 py-2 bg-surface-container-low border border-outline-variant hover:border-on-surface text-on-surface font-label text-xs font-semibold transition-colors">
                                Sitio Web ↗
                            </a>
                        @endif
                        @if($store->contact?->instagram)
                            <a href="https://instagram.com/{{ ltrim($store->contact->instagram, '@') }}" target="_blank" class="px-4 py-2 bg-surface-container-low border border-outline-variant hover:border-primary hover:text-primary text-on-surface font-label text-xs font-semibold transition-colors">
                                Instagram ↗
                            </a>
                        @endif
                        @if($store->contact?->facebook)
                            <a href="{{ str_starts_with($store->contact->facebook, 'http') ? $store->contact->facebook : 'https://facebook.com/' . ltrim($store->contact->facebook, '/') }}" target="_blank" class="px-4 py-2 bg-surface-container-low border border-outline-variant hover:border-on-surface text-on-surface font-label text-xs font-semibold transition-colors">
                                Facebook ↗
                            </a>
                        @endif
                        @if($store->contact?->tiktok)
                            <a href="https://tiktok.com/@{{ ltrim($store->contact->tiktok, '@') }}" target="_blank" class="px-4 py-2 bg-on-surface text-surface font-label text-xs font-semibold hover:bg-primary transition-colors">
                                TikTok ↗
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right Column: Payments & Shipping --}}
            <div class="space-y-4 sm:space-y-6">
                <div class="bg-surface border border-outline-variant rounded-xl sm:rounded-none p-5 sm:p-6">
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-secondary">MEDIOS ACEPTADOS</span>
                    <h3 class="font-headline text-lg font-bold text-on-surface mt-1 pb-3 mb-4 border-b border-outline-variant">Métodos de Pago</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse($store->paymentMethods as $m)
                            <span class="bg-surface-container-low text-on-surface px-3 py-1.5 text-xs font-medium border border-outline-variant inline-flex items-center gap-1.5">
                                <span>{{ $m->icon }}</span>
                                <span>{{ $m->display_name }}</span>
                            </span>
                        @empty
                            <p class="text-xs text-outline font-body">Consultar con la tienda.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-surface border border-outline-variant rounded-xl sm:rounded-none p-5 sm:p-6">
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">COBERTURA</span>
                    <h3 class="font-headline text-lg font-bold text-on-surface mt-1 pb-3 mb-4 border-b border-outline-variant">Opciones de Envío</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse($store->shippingDestinations as $d)
                            <span class="bg-surface-container-low text-on-surface px-3 py-1.5 font-mono text-[11px] uppercase tracking-wider border border-outline-variant">
                                {{ $d->display_name }}
                            </span>
                        @empty
                            <p class="text-xs text-outline font-body">Consultar con la tienda.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Location & Hours --}}
        <div class="order-3 bg-surface border border-outline-variant rounded-xl sm:rounded-none p-5 sm:p-6 lg:p-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-outline-variant pb-4 mb-6">
                <div>
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">CÓMO LLEGAR</span>
                    <h2 class="font-headline text-2xl font-bold text-on-surface mt-1">Ubicación y Horarios</h2>
                </div>
                @if($store->location?->address)
                    <a href="{{ $store->location->google_maps_url ?: 'https://www.google.com/maps/search/' . urlencode($store->location->address) }}"
                       target="_blank"
                       class="font-label text-xs font-semibold text-on-surface hover:text-primary underline underline-offset-4">
                        Abrir en Google Maps ↗
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-outline block mb-1">Dirección</span>
                    <p class="font-title text-base font-semibold text-on-surface">{{ $store->location?->address ?? 'Consultar dirección' }}</p>
                    <p class="font-mono text-xs uppercase text-on-surface-variant mt-1">Zona: {{ $store->zone->name ?? 'Encarnación' }}</p>
                </div>
                <div>
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-outline block mb-1">Horarios de Atención</span>
                    <p class="font-title text-base font-semibold text-on-surface">{{ $store->location?->hours_text ?? 'Consultar horarios' }}</p>
                </div>
            </div>

            <div class="aspect-video w-full bg-surface-container-low border border-outline-variant overflow-hidden">
                @if($store->location?->address || ($store->location?->latitude && $store->location?->longitude))
                    <iframe
                        width="100%"
                        height="100%"
                        frameborder="0"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://maps.google.com/maps?q={{ urlencode(($store->location->address ?? '') . ' ' . ($store->zone->name ?? '') . ' Encarnacion Paraguay') }}&t=&z=15&ie=UTF8&iwloc=&output=embed">
                    </iframe>
                @else
                    <div class="w-full h-full flex items-center justify-center font-mono text-xs uppercase text-outline">Mapa no disponible</div>
                @endif
            </div>
        </div>

        {{-- Store Catalog / Price List --}}
        @if($filteredItems->total() > 0)
            <div class="order-1 space-y-5 sm:space-y-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 sm:gap-4 border-b border-outline-variant pb-3.5 sm:pb-4">
                    <div>
                        <span class="font-mono text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-primary">CATÁLOGO DE LA TIENDA</span>
                        <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface mt-0.5 sm:mt-1">Lista de Precios</h2>
                    </div>

                    <div class="flex flex-row gap-2 sm:gap-3 w-full md:w-auto">
                        <input wire:model.live="search" type="text" placeholder="Buscar producto..."
                               class="flex-1 sm:w-72 bg-surface-container-low border border-outline-variant rounded-lg sm:rounded-none px-3.5 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-body text-on-surface placeholder:text-outline focus:bg-surface focus:border-on-surface focus:ring-0">

                        <select wire:model.live="selectedCurrency"
                                class="bg-surface border border-outline-variant rounded-lg sm:rounded-none px-2.5 sm:px-4 py-2 sm:py-2.5 font-mono text-xs font-bold text-on-surface focus:border-on-surface focus:ring-0 shrink-0">
                            <option value="PYG">PYG (Gs.)</option>
                            @foreach($currencies as $currency)
                                <option value="{{ $currency->currency_code }}">{{ $currency->currency_code }} ({{ $currency->symbol }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 items-stretch">
                    @forelse($filteredItems as $item)
                        @php $itemImages = $imagesGroups[$item->name] ?? []; @endphp
                        <article class="h-full bg-surface border border-outline-variant rounded-xl sm:rounded-none overflow-hidden flex flex-col justify-between hover:border-on-surface transition-colors group">
                            <div>
                                <div class="aspect-[4/3] bg-surface-container-low border-b border-outline-variant relative overflow-hidden flex items-center justify-center p-2.5 sm:p-4">
                                    @if(!empty($itemImages))
                                        <img src="{{ $itemImages[0] }}" alt="{{ $item->name }}" class="w-full h-full object-contain group-hover:scale-105 transition duration-500">
                                    @else
                                        <svg class="h-10 w-10 sm:h-12 sm:w-12 text-outline-variant" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    @endif

                                    <span class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-on-surface text-surface font-mono text-[9px] sm:text-[10px] font-bold px-1.5 sm:px-2 py-0.5 rounded sm:rounded-none uppercase tracking-wider truncate max-w-[65%]">
                                        {{ $item->category ?: 'General' }}
                                    </span>

                                    <button wire:click.stop="toggleWishlist({{ $item->id }})" type="button" class="absolute top-2 right-2 sm:top-3 sm:right-3 z-10 w-8 h-8 rounded-lg sm:rounded-none bg-surface border border-outline-variant flex items-center justify-center transition-colors {{ in_array($item->id, $wishlist) ? 'text-primary border-primary' : 'text-on-surface-variant hover:text-primary hover:border-on-surface' }}">
                                        <svg class="h-4 w-4" fill="{{ in_array($item->id, $wishlist) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="p-3 sm:p-4 flex flex-col gap-1.5">
                                    <h4 class="font-title text-xs sm:text-sm font-semibold text-on-surface leading-snug line-clamp-2 min-h-[2.25rem] sm:min-h-[2.5rem] group-hover:text-primary transition-colors capitalize">
                                        {{ $item->name }}
                                    </h4>

                                    @php
                                        $displayPrice = (float)$item->price;
                                        $displaySymbol = 'Gs';
                                        if($selectedCurrency !== 'PYG' && $activeRate) {
                                            $displayPrice = (float)$item->price / $activeRate->rate_to_pyg;
                                            $displaySymbol = $activeRate->symbol;
                                        }
                                    @endphp

                                    <div class="flex items-center justify-between gap-1 pt-0.5">
                                        <div class="font-mono text-sm sm:text-lg font-bold text-on-surface tabular-nums whitespace-nowrap">
                                            @if($selectedCurrency === 'PYG')
                                                Gs. {{ number_format($displayPrice, 0, ',', '.') }}
                                            @else
                                                {{ $displaySymbol }} {{ number_format($displayPrice, 2, ',', '.') }}
                                            @endif
                                        </div>
                                        <span class="hidden sm:inline font-mono text-[10px] uppercase {{ ($item->stock ?? 0) > 0 ? 'text-secondary' : 'text-primary' }}">
                                            {{ ($item->stock ?? 0) > 0 ? 'Stock' : 'Sin stock' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 sm:p-4 pt-0">
                                @php
                                    $whatsapp = $store->contact?->whatsapp_clean ?? '';
                                    $formattedPriceForWa = $selectedCurrency === 'PYG'
                                        ? number_format($displayPrice, 0, ',', '.') . ' Gs'
                                        : $displaySymbol . ' ' . number_format($displayPrice, 2, ',', '.');
                                    $text = "¡Hola! Vi el producto *{$item->name}* (Precio: {$formattedPriceForWa}) en su perfil de ZonaCompras y estoy interesado. ¿Tienen disponibilidad?";
                                @endphp
                                <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode($text) }}"
                                   target="_blank"
                                   wire:click.stop="logWhatsAppClick('{{ $item->name }}')"
                                   class="w-full inline-flex items-center justify-center gap-1.5 sm:gap-2 py-2 sm:py-2.5 bg-secondary hover:bg-on-secondary-container text-on-secondary rounded-lg sm:rounded-none font-label text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-colors">
                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                                    <span>WhatsApp</span>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-16 text-center bg-surface-container-low border border-outline-variant">
                            <h3 class="font-headline text-xl font-bold text-on-surface">Sin coincidencias</h3>
                            <p class="font-body text-sm text-on-surface-variant mt-1">Prueba buscando con otro término.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $filteredItems->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
