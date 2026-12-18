<div class="bg-surface text-on-surface min-h-screen">
    @section('meta_title', $product->name . ' - Comparar Precios | ' . ($globalSettings['site_name'] ?? 'ZonaCompras'))
    @section('meta_description', 'Compara precios de ' . $product->name . ' en tiendas de ' . ($product->store->zone->name ?? 'Encarnación') . '. Encuentra la mejor oferta y contacta directo por WhatsApp.')
    {{-- SEO Optimization: Schema.org Product --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "{{ $product->name }}",
      "image": "{{ $product->getImageUrl() }}",
      "description": "{{ Str::limit(strip_tags($product->description), 160) }}",
      "brand": {
        "@type": "Brand",
        "name": "{{ explode(' ', $product->name)[0] }}"
      },
      "offers": {
        "@type": "AggregateOffer",
        "priceCurrency": "PYG",
        "lowPrice": "{{ $offers[0]['price'] ?? 0 }}",
        "offerCount": "{{ count($offers) }}"
      }
    }
    </script>

    {{-- Breadcrumbs --}}
    <div class="border-b border-outline-variant bg-surface-container-low">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
            <ol class="flex flex-wrap items-center gap-2 font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">
                <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Inicio</a></li>
                <li class="text-outline">/</li>
                <li>{{ $product->category ?: 'General' }}</li>
                <li class="text-outline">/</li>
                <li class="text-on-surface font-bold truncate max-w-xs sm:max-w-md">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-start">

            {{-- Left: Product Media --}}
            <div class="lg:col-span-5">
                <div class="bg-surface-container-low rounded-xl sm:rounded-none p-6 sm:p-8 border border-outline-variant flex items-center justify-center aspect-[4/3] sm:aspect-square relative group">
                    @php
                        $displayImg = ($product->masterProduct && $product->masterProduct->image_path)
                                      ? $product->masterProduct->getImageUrl()
                                      : $product->getImageUrl();
                    @endphp
                    @if($displayImg)
                        <img src="{{ $displayImg }}" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="text-outline-variant">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 16H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h12c.55 0 1 .45 1 1v12c0 .55-.45 1-1 1zm-4.5-9L11 14l-2.5-3L5 17h14l-4.5-7z"/></svg>
                        </div>
                    @endif

                    {{-- Square Wishlist Toggle --}}
                    <button wire:click="toggleWishlist({{ $product->id }})"
                            type="button"
                            aria-label="Guardar en favoritos"
                            class="absolute top-3 right-3 sm:top-4 sm:right-4 h-10 w-10 sm:h-11 sm:w-11 rounded-lg sm:rounded-none bg-surface border flex items-center justify-center transition-colors {{ in_array($product->id, $wishlist) ? 'text-primary border-primary bg-surface' : 'text-on-surface-variant border-outline-variant hover:border-on-surface hover:text-primary' }}">
                        <svg class="h-5 w-5" fill="{{ in_array($product->id, $wishlist) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Right: Price Comparison & Specs --}}
            <div class="lg:col-span-7 space-y-8">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary block mb-2">
                                {{ $product->masterProduct ? $product->masterProduct->category : ($product->category ?: 'General') }}
                            </span>
                            <h1 class="font-display text-3xl md:text-4xl font-bold text-on-surface tracking-tight leading-tight capitalize">
                                {{ $product->masterProduct ? $product->masterProduct->name : $product->name }}
                            </h1>
                        </div>
                        {{-- Botón Compartir Oferta (nativo en Android/iOS + fallback portapapeles) --}}
                        <button type="button"
                                onclick="window.zcShare({ title: @js($product->name . ' en ZonaCompras'), text: @js('Mira este precio en ZonaCompras: Gs. ' . number_format($offers[0]['price'] ?? 0, 0, ',', '.')), url: window.location.href })"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-surface border border-outline-variant hover:border-on-surface rounded-lg sm:rounded-none text-on-surface font-label text-xs font-semibold uppercase tracking-wider transition-colors shrink-0">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                            <span>Compartir</span>
                        </button>
                    </div>

                    @php
                        $minOfferPrice = (int) round((float) ($offers[0]['price'] ?? 0));
                        $maxOfferPrice = (int) round((float) (collect($offers)->max('price') ?? 0));
                        $savingsPyg = max(0, $maxOfferPrice - $minOfferPrice);
                    @endphp

                    @if(count($offers) > 1 && $savingsPyg > 0)
                        <div class="mt-4 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl sm:rounded-none flex items-center justify-between gap-3">
                            <span class="font-body text-xs sm:text-sm font-semibold text-emerald-900">
                                ¡Ahorrás hasta <strong class="font-mono tabular-nums">Gs. {{ number_format($savingsPyg, 0, ',', '.') }}</strong> eligiendo el mejor precio!
                            </span>
                            <span class="font-mono text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 bg-emerald-600 text-white rounded sm:rounded-none shrink-0">
                                Ahorro
                            </span>
                        </div>
                    @endif

                    {{-- KPI Strip --}}
                    <div class="grid grid-cols-2 border border-outline-variant rounded-xl sm:rounded-none overflow-hidden mt-5 sm:mt-6 bg-surface-container-low">
                        <div class="p-5">
                            <p class="font-mono text-[10px] font-bold text-on-surface-variant uppercase tracking-wider mb-1">Mejor Precio</p>
                            <p class="font-mono text-2xl font-bold text-primary tabular-nums">
                                Gs. {{ number_format($offers[0]['price'] ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-5 border-l border-outline-variant">
                            <p class="font-mono text-[10px] font-bold text-on-surface-variant uppercase tracking-wider mb-1">Ofertas Comparadas</p>
                            <p class="font-display text-2xl font-bold text-on-surface tabular-nums">
                                {{ count($offers) }} <span class="font-mono text-xs uppercase text-on-surface-variant font-normal">{{ count($offers) === 1 ? 'Tienda' : 'Tiendas' }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Offers Matrix --}}
                <div class="space-y-4">
                    <div class="flex items-end justify-between border-b border-outline-variant pb-3">
                        <h2 class="font-headline text-xl font-bold text-on-surface">Ofertas Disponibles</h2>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant">Ordenado por menor precio</span>
                    </div>

                    <div class="divide-y divide-outline-variant border border-outline-variant rounded-xl sm:rounded-none overflow-hidden">
                        @foreach($offers as $offer)
                        <div class="p-4 sm:p-5 {{ $loop->first ? 'bg-surface-container-low' : 'bg-surface' }} hover:bg-surface-container transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 sm:gap-4">
                            <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                                @php
                                    $isDemoOfferLogo = empty($offer['store_logo']) || str_contains((string) $offer['store_logo'], 'demo-stores/') || str_contains((string) $offer['store_logo'], 'muestra/');
                                    $offerWords = preg_split('/\s+/', trim($offer['store_name']));
                                    $offerInitials = mb_strtoupper(mb_substr($offerWords[0] ?? '', 0, 1) . mb_substr($offerWords[1] ?? '', 0, 1));
                                @endphp
                                <div class="h-12 w-12 sm:h-14 sm:w-14 rounded-lg sm:rounded-none {{ $isDemoOfferLogo ? 'bg-primary/10 text-primary' : 'bg-surface text-on-surface' }} border border-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                                    @if(! $isDemoOfferLogo)
                                        <img src="{{ $offer['store_logo'] }}" alt="{{ $offer['store_name'] }}" class="h-full w-full object-contain p-1">
                                    @else
                                        <span class="font-display text-base sm:text-lg font-bold">{{ $offerInitials }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('stores.public', $offer['store_slug']) }}" class="font-title text-base font-semibold text-on-surface hover:text-primary transition-colors truncate">
                                            {{ $offer['store_name'] }}
                                        </a>
                                        @if($loop->first)
                                            <span class="px-2 py-0.5 bg-primary text-on-primary font-mono text-[10px] font-bold uppercase tracking-wider">Mejor Precio</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant mt-0.5">
                                        {{ $offer['store_zone'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-5 shrink-0">
                                <div class="text-left sm:text-right">
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-outline block">Precio</span>
                                    <span class="font-mono text-xl font-bold text-on-surface tabular-nums">Gs. {{ number_format($offer['price'], 0, ',', '.') }}</span>
                                </div>
                                @if(!empty($offer['whatsapp']))
                                    <a href="https://wa.me/{{ $offer['whatsapp'] }}?text={{ urlencode('¡Hola! Vi su oferta de ' . $product->name . ' en ZonaCompras.') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary hover:bg-on-secondary-container text-on-secondary rounded-lg sm:rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                                        <span>WhatsApp</span>
                                    </a>
                                @else
                                    <a href="{{ route('stores.public', $offer['store_slug']) }}"
                                       class="inline-flex items-center px-4 py-2.5 bg-on-surface hover:bg-primary text-surface rounded-lg sm:rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                        Ver tienda →
                                    </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Description --}}
                <div class="bg-surface border border-outline-variant p-6 space-y-3">
                    <h3 class="font-mono text-[11px] font-bold text-primary uppercase tracking-wider">Descripción Detallada</h3>
                    <div class="font-body text-sm text-on-surface-variant leading-relaxed">
                        @php
                            $desc = ($product->masterProduct && $product->masterProduct->description)
                                    ? $product->masterProduct->description
                                    : $product->description;
                        @endphp
                        @if($desc)
                            {!! nl2br(e($desc)) !!}
                        @else
                            <p>No hay descripción técnica disponible para este modelo. Puedes solicitar fichas técnicas o fotos adicionales contactando a cualquiera de las tiendas vía WhatsApp.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
