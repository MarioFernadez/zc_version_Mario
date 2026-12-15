<div class="min-h-screen bg-surface text-on-surface">
    @section('meta_title', 'ZonaCompras - Directorio y Comparador de Precios en Encarnación')
    @section('meta_description', 'Encuentra las mejores tiendas y productos en Encarnación y la región en un solo lugar. Comparador de precios de electrónica, tecnología y más. Contacta directo por WhatsApp.')

    @if(!$search)
    {{-- Main Carousel Section --}}
    @if($slides->isNotEmpty())
    <section class="w-full relative group border-b border-outline-variant"
             x-data="{
                activeSlide: 0,
                touchStartX: 0,
                slides: {{ $slides->map(fn($s) => ['id' => $s->id, 'image' => $s->image_url, 'title' => $s->title, 'desc' => $s->description, 'link' => $s->link])->toJson() }},
                next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length },
                prev() { this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length },
                handleTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX; },
                handleTouchEnd(e) {
                    const delta = e.changedTouches[0].screenX - this.touchStartX;
                    if (delta < -40) this.next();
                    if (delta > 40) this.prev();
                }
             }"
             @touchstart.passive="handleTouchStart($event)"
             @touchend.passive="handleTouchEnd($event)"
             x-init="setInterval(() => next(), 8000)">

        <div class="relative w-full h-[380px] md:h-[420px] lg:h-[460px] overflow-hidden bg-inverse-surface">
            <template x-for="(slide, index) in slides" :key="slide.id">
                <div x-show="activeSlide === index"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">

                    <div :style="`background-image: url('${slide.image}')`" class="w-full h-full bg-cover bg-center">
                        <div class="absolute inset-0 bg-gradient-to-r from-inverse-surface/75 via-inverse-surface/35 to-transparent flex items-center">
                            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
                                <div class="max-w-2xl text-left">
                                    <h2 x-show="slide.title" x-text="slide.title" class="font-display text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight tracking-tight"></h2>
                                    <p x-show="slide.desc" x-text="slide.desc" class="font-body text-base md:text-xl text-white/85 mb-8 max-w-lg"></p>

                                    <div x-show="slide.link">
                                        <a :href="slide.link" target="_blank" class="inline-flex items-center justify-center gap-2 px-7 py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-sm font-semibold hover:bg-primary-container transition-colors">
                                            <span>Ver Más</span>
                                            <span>→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Square Editorial Arrows (visibles en móvil y en hover en escritorio) --}}
            <button @click="prev()" aria-label="Anterior" class="absolute left-3 sm:left-8 top-1/2 -translate-y-1/2 bg-inverse-surface/65 hover:bg-primary w-10 h-10 rounded-none border border-white/20 flex items-center justify-center text-white transition-all opacity-80 sm:opacity-0 sm:group-hover:opacity-100 z-20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <button @click="next()" aria-label="Siguiente" class="absolute right-3 sm:right-8 top-1/2 -translate-y-1/2 bg-inverse-surface/65 hover:bg-primary w-10 h-10 rounded-none border border-white/20 flex items-center justify-center text-white transition-all opacity-80 sm:opacity-0 sm:group-hover:opacity-100 z-20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
            </button>

            {{-- Progress Indicators --}}
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center space-x-2 z-30">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="activeSlide = index"
                            class="relative h-1 transition-all duration-300 overflow-hidden"
                            :class="activeSlide === index ? 'w-14 bg-white/30' : 'w-8 bg-white/15 hover:bg-white/30'">
                        <div x-show="activeSlide === index"
                             class="absolute inset-0 bg-primary origin-left"
                             x-init="$el.style.animation = 'carousel-progress 8s linear forwards'"
                             :style="activeSlide === index ? '' : 'width: 0%'"></div>
                    </button>
                </template>
            </div>
        </div>
    </section>

    <style>
        @keyframes carousel-progress {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }
    </style>
    @endif

    {{-- Glanceable Editorial Directory Metrics Bar --}}
    <section class="border-b border-outline-variant bg-surface-container-low">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-center">
                <div class="flex flex-col">
                    <span class="font-display text-2xl font-bold text-on-surface tabular-nums">{{ $totalStoresCount }}+</span>
                    <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">Tiendas activas</span>
                </div>
                <div class="flex flex-col md:border-l md:border-outline-variant md:pl-5">
                    <span class="font-display text-2xl font-bold text-on-surface tabular-nums">{{ $totalZonesCount }} Zonas</span>
                    <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">Encarnación e Itapúa</span>
                </div>
                <div class="flex flex-col md:border-l md:border-outline-variant md:pl-5">
                    <span class="font-display text-2xl font-bold text-secondary tabular-nums">{{ $totalProductsCount }}+</span>
                    <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">Productos comparables</span>
                </div>
                <div class="flex md:justify-end md:border-l md:border-outline-variant md:pl-5">
                    <a href="{{ route('stores.public_list') }}" class="inline-flex items-center gap-2 font-label text-xs font-semibold text-primary hover:underline underline-offset-4 uppercase tracking-wider">
                        <span>Explorar directorio completo</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Search Results Section --}}
    @if($search)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-outline-variant pb-5 mb-8">
            <div class="flex flex-col gap-1">
                <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary">RESULTADOS DE BÚSQUEDA</span>
                <h2 class="font-headline text-2xl md:text-3xl font-bold text-on-surface tracking-tight">
                    {{ count($matchingProducts) }} {{ count($matchingProducts) === 1 ? 'producto encontrado' : 'productos encontrados' }} para "{{ $search }}"
                </h2>
            </div>
            <a href="{{ route('home') }}" class="font-label text-xs font-semibold text-on-surface hover:text-primary underline underline-offset-4 shrink-0">
                ← Limpiar búsqueda
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 items-stretch">
            @foreach($matchingProducts as $product)
                <article wire:key="grouped-{{ $product['slug'] }}"
                         class="h-full bg-surface border border-outline-variant rounded-none flex flex-col justify-between transition-colors hover:border-on-surface group">
                    <div>
                        <a href="{{ route('product.compare', $product['slug']) }}" class="relative bg-surface-container-low border-b border-outline-variant aspect-[4/3] overflow-hidden p-4 flex items-center justify-center">
                            @if($product['image_url'])
                                <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}" loading="lazy" decoding="async" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                            @else
                                <svg class="w-12 h-12 text-outline-variant" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 16H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h12c.55 0 1 .45 1 1v12c0 .55-.45 1-1 1zm-4.5-9L11 14l-2.5-3L5 17h14l-4.5-7z"/></svg>
                            @endif
                            <span class="absolute top-3 right-3 px-2 py-0.5 bg-on-surface text-surface font-mono text-[10px] font-bold uppercase tracking-wider">
                                {{ $product['count'] }} {{ $product['count'] > 1 ? 'ofertas' : 'oferta' }}
                            </span>
                        </a>

                        <div class="p-4 flex flex-col gap-1.5">
                            <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">
                                {{ $product['category'] ?? 'General' }}
                            </span>
                            <a href="{{ route('product.compare', $product['slug']) }}" class="font-title text-sm sm:text-base font-semibold text-on-surface line-clamp-2 leading-snug group-hover:text-primary transition-colors min-h-[2.75rem] capitalize">
                                {{ $product['name'] }}
                            </a>
                            <div class="pt-1">
                                <span class="font-mono text-[10px] uppercase text-outline block">Desde</span>
                                <p class="font-mono text-lg font-bold text-on-surface tabular-nums">
                                    Gs. {{ number_format($product['min_price'], 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 pt-0">
                        <a href="{{ route('product.compare', $product['slug']) }}" class="w-full py-2.5 bg-on-surface text-surface rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary transition-colors flex items-center justify-center">
                            Ver mejor precio →
                        </a>
                    </div>
                </article>
            @endforeach

            @if(count($matchingProducts) === 0)
                <div class="col-span-full py-20 text-center border border-outline-variant bg-surface-container-low">
                    <p class="font-headline text-xl font-bold text-on-surface">No encontramos coincidencias para "{{ $search }}"</p>
                    <p class="font-body text-sm text-on-surface-variant mt-2">Prueba con otro término o explora el directorio de tiendas.</p>
                    <a href="{{ route('stores.public_list') }}" class="mt-6 inline-flex items-center px-6 py-2.5 bg-primary text-on-primary font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                        Ver todas las tiendas
                    </a>
                </div>
            @endif
        </div>
    </section>
    @endif

    @if(!$search)
    {{-- Tiendas Destacadas (Editorial Cards + Horizontal Carousel) --}}
    @if($featuredStores->isNotEmpty())
    <section id="tiendas" class="border-b border-outline-variant bg-surface py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6"
             x-data="{
                atBeginning: true,
                atEnd: false,
                next() {
                    this.atBeginning = false;
                    this.$refs.carousel.scrollBy({ left: this.$refs.carousel.clientWidth, behavior: 'smooth' });
                },
                prev() {
                    this.atEnd = false;
                    this.$refs.carousel.scrollBy({ left: -this.$refs.carousel.clientWidth, behavior: 'smooth' });
                },
                updateStatus() {
                    this.atBeginning = this.$refs.carousel.scrollLeft <= 2;
                    this.atEnd = this.$refs.carousel.scrollLeft + this.$refs.carousel.clientWidth >= this.$refs.carousel.scrollWidth - 2;
                }
             }">

            {{-- Section Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-outline-variant pb-4">
                <div class="flex flex-col gap-1">
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary">SELECCIÓN VERIFICADA</span>
                    <h2 class="font-headline text-2xl md:text-3xl font-bold text-on-surface tracking-tight">Tiendas Destacadas</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="prev()" type="button" aria-label="Anterior tienda destacada" class="inline-flex items-center justify-center w-10 h-10 bg-surface text-on-surface rounded-none border border-outline-variant hover:border-on-surface hover:bg-surface-container-low transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <button @click="next()" type="button" aria-label="Siguiente tienda destacada" class="inline-flex items-center justify-center w-10 h-10 bg-surface text-on-surface rounded-none border border-outline-variant hover:border-on-surface hover:bg-surface-container-low transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </div>

            {{-- Featured Stores Track --}}
            <div x-ref="carousel"
                 @scroll.debounce.100ms="updateStatus()"
                 class="flex overflow-x-auto gap-6 pb-2 snap-x snap-mandatory scrollbar-hide">
                @foreach($featuredStores as $store)
                <div class="flex-shrink-0 w-full md:w-[calc(50%-12px)] snap-start">
                    <a href="{{ route('stores.public', $store->slug) }}"
                       class="h-full bg-surface border border-outline-variant rounded-none p-6 flex items-center justify-between gap-4 transition-colors hover:border-on-surface hover:bg-surface-container-low/50 group cursor-pointer">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-14 h-14 bg-surface-container-low border border-outline-variant flex items-center justify-center shrink-0 overflow-hidden">
                                @if($store->logo)
                                    <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain p-1">
                                @else
                                    <span class="font-display text-xl font-bold text-on-surface">{{ strtoupper(substr($store->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <div class="flex flex-col gap-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-title text-base font-semibold text-on-surface group-hover:text-primary transition-colors truncate">{{ $store->name }}</h3>
                                    <span class="inline-flex items-center px-2 py-0.5 bg-primary text-on-primary rounded-none font-mono text-[10px] font-bold uppercase tracking-wider shrink-0">
                                        DESTACADA
                                    </span>
                                    @if($store->is_demo)
                                        <span class="inline-flex items-center px-1.5 py-0.5 bg-surface-container text-on-surface-variant border border-outline-variant rounded-none font-mono text-[9px] uppercase tracking-wider shrink-0">
                                            MUESTRA
                                        </span>
                                    @endif
                                </div>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant truncate">
                                    {{ $store->zone->name ?? 'Encarnación' }} · {{ $store->category->name ?? 'Comercio' }}
                                </p>
                            </div>
                        </div>
                        <span class="font-label text-xs font-semibold text-on-surface group-hover:text-primary underline underline-offset-4 shrink-0 whitespace-nowrap transition-colors">
                            Ver tienda →
                        </span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Nuevas Tiendas (Editorial Continuous Grid) --}}
    @if($latestStores->isNotEmpty())
    <section class="border-b border-outline-variant bg-surface-container-low py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">RECIÉN SUMADAS AL DIRECTORIO</span>
                    <h2 class="font-headline text-2xl md:text-3xl font-bold text-on-surface tracking-tight">Nuevas Tiendas</h2>
                </div>
                <a href="{{ route('stores.public_list') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-surface text-on-surface rounded-none border border-on-surface font-label text-xs font-semibold uppercase tracking-wider hover:bg-on-surface hover:text-surface transition-colors self-start sm:self-auto">
                    <span>Ver más tiendas</span>
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 border-t border-l border-outline-variant items-stretch">
                @foreach($latestStores as $store)
                <a href="{{ route('stores.public', $store->slug) }}"
                   class="h-full bg-surface border-r border-b border-outline-variant rounded-none p-5 flex flex-col justify-between gap-5 transition-colors hover:bg-surface-container group">
                    <div class="flex items-start justify-between gap-2">
                        <div class="w-11 h-11 bg-surface-container-low border border-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                            @if($store->logo)
                                <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" class="w-full h-full object-contain p-1">
                            @else
                                <span class="font-headline text-base font-bold text-on-surface">{{ strtoupper(substr($store->name, 0, 1)) }}</span>
                            @endif
                        </div>
                        @if($store->is_demo)
                            <span class="font-mono text-[9px] uppercase text-outline border border-outline-variant px-1.5 py-0.5">Muestra</span>
                        @endif
                    </div>
                    <header class="flex flex-col gap-1">
                        <h3 class="font-title text-sm font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-1">{{ $store->name }}</h3>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant truncate">{{ $store->zone->name ?? 'Encarnación' }}</p>
                    </header>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Novedades + Right Sidebar (Vertical Banner + 3 Square Commerce Slots, NON-STICKY) --}}
    <section id="novedades" class="border-b border-outline-variant bg-surface py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                {{-- Left Column: Novedades --}}
                <div class="flex-1 w-full">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-outline-variant pb-4 mb-6">
                        <div class="flex flex-col gap-1">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary">CATÁLOGO RECIENTE</span>
                            <h2 class="font-headline text-2xl md:text-3xl font-bold text-on-surface tracking-tight">{{ $selectedCategory ?: 'Novedades' }}</h2>
                            <p class="font-body text-sm text-on-surface-variant">{{ $selectedCategory ? 'Explora lo mejor en ' . $selectedCategory : 'Descubre los últimos productos agregados por comercios de Encarnación.' }}</p>
                        </div>
                        <a href="{{ route('stores.public_list') }}" class="font-label text-xs font-semibold text-on-surface hover:text-primary underline underline-offset-4 shrink-0">
                            Ver directorio completo →
                        </a>
                    </div>

                    {{-- Chips Horizontales Rápidos de Categorías (1 toque en móvil y escritorio) --}}
                    @if(count($categories) > 0)
                        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-4 mb-6">
                            <button type="button"
                                    wire:click="$set('selectedCategory', null)"
                                    class="shrink-0 px-3.5 py-2 border font-mono text-[11px] font-bold uppercase tracking-wider transition-colors {{ is_null($selectedCategory) ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                                Todos
                            </button>
                            @foreach($categories as $cat)
                                <button type="button"
                                        wire:click="selectCategory('{{ addslashes($cat) }}')"
                                        class="shrink-0 px-3.5 py-2 border font-mono text-[11px] font-bold uppercase tracking-wider transition-colors {{ $selectedCategory === $cat ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div wire:loading.class="opacity-50 pointer-events-none" wire:target="selectCategory,selectedCategory" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch transition-opacity">
                        @forelse($latestProducts as $product)
                        <article wire:click="openProduct({{ $product->id }})"
                                 class="h-full bg-surface border border-outline-variant rounded-none flex flex-col justify-between transition-colors hover:border-on-surface group cursor-pointer">
                            <div>
                                {{-- Product Image --}}
                                <div class="relative bg-surface-container-low border-b border-outline-variant aspect-[4/3] overflow-hidden p-4 flex items-center justify-center">
                                    @php $imageUrl = $product->getImageUrl(); @endphp
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain img-zoom-hover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-outline-variant">
                                            <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 16H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h12c.55 0 1 .45 1 1v12c0 .55-.45 1-1 1zm-4.5-9L11 14l-2.5-3L5 17h14l-4.5-7z"/></svg>
                                        </div>
                                    @endif

                                    @if($product->stock <= 0)
                                        <span class="absolute top-3 left-3 bg-outline text-white font-mono text-[10px] font-bold px-2 py-0.5 uppercase tracking-wider z-10">
                                            Agotado
                                        </span>
                                    @elseif($product->created_at && $product->created_at->gt(now()->subDays(7)))
                                        <span class="absolute top-3 left-3 bg-primary text-on-primary font-mono text-[10px] font-bold px-2 py-0.5 uppercase tracking-wider z-10">
                                            NUEVO
                                        </span>
                                    @endif

                                    {{-- Square Wishlist Button --}}
                                    <button wire:click.stop="toggleWishlist({{ $product->id }})"
                                            type="button"
                                            aria-label="Guardar en favoritos"
                                            class="absolute top-3 right-3 z-10 w-9 h-9 bg-surface border border-outline-variant flex items-center justify-center transition-colors hover:border-on-surface {{ in_array($product->id, $wishlist) ? 'text-primary border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                                        <svg class="h-4 w-4" fill="{{ in_array($product->id, $wishlist) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                        </svg>
                                    </button>
                                </div>

                                {{-- Product Info --}}
                                <div class="p-4 flex flex-col gap-1.5">
                                    <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">
                                        {{ $product->category ?: 'General' }}
                                    </span>
                                    <h4 class="font-title text-sm sm:text-base font-semibold text-on-surface line-clamp-2 leading-snug min-h-[2.75rem] group-hover:text-primary transition-colors capitalize">
                                        {{ $product->name }}
                                    </h4>

                                    {{-- Main Price --}}
                                    <p class="font-mono text-lg font-bold text-on-surface tabular-nums pt-1">
                                        Gs. {{ number_format($product->price, 0, ',', '.') }}
                                    </p>

                                    {{-- Secondary Currencies (protegido contra división por cero) --}}
                                    @if((($exchangeRates['USD'] ?? 0) > 0) || (($exchangeRates['ARS'] ?? 0) > 0))
                                    <div class="flex items-center gap-3 font-mono text-[11px] text-on-surface-variant tabular-nums">
                                        @if(($exchangeRates['USD'] ?? 0) > 0)
                                            <span><strong class="text-secondary">U$</strong> {{ number_format($product->price / $exchangeRates['USD'], 0, ',', '.') }}</span>
                                        @endif
                                        @if(($exchangeRates['ARS'] ?? 0) > 0)
                                            <span><strong class="text-outline">P$</strong> {{ number_format($product->price / $exchangeRates['ARS'], 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Card Footer: Store + Visible WhatsApp Button --}}
                            <footer class="px-4 py-3 bg-surface-container-low border-t border-outline-variant flex items-center justify-between gap-2">
                                <div class="flex flex-col min-w-0">
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-outline">TIENDA</span>
                                    <a href="{{ route('stores.public', $product->store->slug) }}"
                                       onclick="event.stopPropagation()"
                                       class="font-body text-xs font-semibold text-on-surface hover:text-primary transition-colors truncate">
                                        {{ $product->store->name }}
                                    </a>
                                </div>
                                @php
                                    $wa = preg_replace('/[^0-9]/', '', $product->store->contact->whatsapp ?? '');
                                @endphp
                                @if($wa)
                                    <a href="https://wa.me/{{ $wa }}?text={{ urlencode('¡Hola! Vi su producto ' . $product->name . ' en ZonaCompras.') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       onclick="event.stopPropagation()"
                                       aria-label="Consultar por WhatsApp"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary text-on-secondary rounded-none font-label text-xs font-semibold hover:bg-on-secondary-container transition-colors shrink-0">
                                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                                        <span>WhatsApp</span>
                                    </a>
                                @else
                                    <a href="{{ route('stores.public', $product->store->slug) }}"
                                       onclick="event.stopPropagation()"
                                       class="inline-flex items-center px-3 py-1.5 bg-on-surface text-surface rounded-none font-label text-xs font-semibold hover:bg-primary transition-colors shrink-0">
                                        Ver tienda →
                                    </a>
                                @endif
                            </footer>
                        </article>
                        @empty
                            <div class="col-span-full py-16 px-6 text-center border border-outline-variant bg-surface-container-low">
                                <p class="font-headline text-lg font-bold text-on-surface">Aún no hay productos en esta categoría</p>
                                <p class="font-body text-sm text-on-surface-variant mt-1">Explora otras categorías o visita el directorio completo de comercios.</p>
                                @if($selectedCategory)
                                    <button type="button" wire:click="$set('selectedCategory', null)" class="mt-4 inline-flex items-center px-5 py-2.5 bg-primary text-on-primary font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                                        Ver todas las novedades
                                    </button>
                                @endif
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Right Column: Vertical Banner (265px) sin texto superpuesto sobre la imagen --}}
                <aside class="w-full lg:w-[265px] shrink-0">
                    <div class="space-y-6">
                        @php
                            $adContactHref = $contactWhatsapp
                                ? 'https://wa.me/' . $contactWhatsapp . '?text=' . urlencode('¡Hola! Quiero consultar planes para anunciar mi comercio en ZonaCompras.')
                                : route('register');
                            $adIsExternal = (bool) $contactWhatsapp;
                        @endphp
                        <div class="w-full max-w-[265px] mx-auto bg-inverse-surface rounded-none overflow-hidden border border-inverse-surface group flex flex-col">
                            @if($sidebarBanner)
                                <a href="{{ $sidebarBanner->link ?: $adContactHref }}" {{ ($sidebarBanner->link && $sidebarBanner->link !== '#') || $adIsExternal ? 'target="_blank" rel="noopener noreferrer"' : '' }} class="block">
                                    <img src="{{ asset('storage/' . $sidebarBanner->image_path) }}" alt="{{ $sidebarBanner->title ?: 'Ofertas de la Semana' }}" loading="lazy" decoding="async" class="w-full h-[460px] object-cover transition duration-700 group-hover:scale-105">
                                    <div class="p-5 bg-inverse-surface border-t border-white/10">
                                        <span class="font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-secondary-container block mb-1">Publicidad</span>
                                        <h3 class="font-display text-lg font-bold text-white leading-snug mb-3">{{ $sidebarBanner->title ?: '¿Quieres anunciar aquí?' }}</h3>
                                        <span class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-primary text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider group-hover:bg-primary-container transition-colors">
                                            {{ $sidebarBanner->link && $sidebarBanner->link !== '#' ? 'Ver Más →' : 'Anúnciate aquí →' }}
                                        </span>
                                    </div>
                                </a>
                            @else
                                <img src="{{ asset('side_banner_example.png') }}" alt="Publicidad ZonaCompras" loading="lazy" decoding="async" class="w-full h-[460px] object-cover">
                                <div class="p-5 bg-inverse-surface border-t border-white/10">
                                    <span class="font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-secondary-container block mb-1">Espacio Publicitario</span>
                                    <h3 class="font-display text-lg font-bold text-white leading-snug mb-3">¿Quieres anunciar tu comercio aquí?</h3>
                                    <a href="{{ $adContactHref }}" {{ $adIsExternal ? 'target="_blank" rel="noopener noreferrer"' : '' }} class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-primary text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                                        Consultar Planes →
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Square Commerce Banners (265x265) --}}
                        @foreach($squareBanners as $sqBanner)
                            @php
                                $sqDefaultLink = $contactWhatsapp
                                    ? 'https://wa.me/' . $contactWhatsapp . '?text=' . urlencode('¡Hola! Quiero consultar para publicar mi comercio en el espacio publicitario de ZonaCompras.')
                                    : '#';
                                $sqHref = ($sqBanner->link && $sqBanner->link !== '#') ? $sqBanner->link : $sqDefaultLink;
                                $sqExternal = $sqHref !== '#';
                            @endphp
                            <div class="relative w-[265px] h-[265px] mx-auto bg-surface-container-low rounded-none overflow-hidden border border-outline-variant hover:border-on-surface transition-colors group">
                                <a href="{{ $sqHref }}" {{ $sqExternal ? 'target="_blank"' : '' }} class="block w-full h-full relative">
                                    <img src="{{ asset('storage/' . $sqBanner->image_path) }}" alt="{{ $sqBanner->title ?: 'Publicidad de comercio' }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                                    @if($sqBanner->title)
                                        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 via-inverse-surface/30 to-transparent flex flex-col justify-end p-5">
                                            <span class="font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-secondary-container mb-1">Espacio Comercial</span>
                                            <h4 class="font-display text-xl font-bold text-white leading-tight mb-3">{{ $sqBanner->title }}</h4>
                                            <span class="inline-flex items-center justify-center px-4 py-2 bg-surface text-on-surface rounded-none font-label text-[11px] font-semibold uppercase tracking-wider group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                                {{ ($sqBanner->link && $sqBanner->link !== '#') ? 'Visitar Comercio' : 'Anunciar mi negocio' }}
                                            </span>
                                        </div>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                </aside>
            </div>
        </div>
    </section>
    @endif

    {{-- Product Detail & Price Comparison Modal (Editorial Style) --}}
    @if($showModal && $selectedProductData)
        <div class="fixed inset-0 z-[200] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
                <div class="fixed inset-0 bg-inverse-surface/60 backdrop-blur-sm transition-opacity" wire:click="closeModal" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-surface rounded-none text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full border border-on-surface relative">
                    <div class="absolute top-4 right-4 z-50">
                        <button wire:click="closeModal" aria-label="Cerrar" class="h-10 w-10 bg-surface hover:bg-on-surface text-on-surface hover:text-surface border border-outline-variant hover:border-on-surface rounded-none flex items-center justify-center transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="flex flex-col md:flex-row h-full max-h-[90vh] overflow-y-auto md:overflow-hidden">
                        {{-- Left: Image Gallery --}}
                        <div class="w-full md:w-[45%] bg-surface-container-low flex flex-col items-center justify-center p-6 md:p-8 relative">
                            @if(!empty($selectedProductData['images']))
                                <div x-data="{ slide: 0, total: {{ count($selectedProductData['images']) }} }" class="w-full h-full flex flex-col items-center">
                                    <div class="relative w-full aspect-square flex items-center justify-center bg-surface border border-outline-variant p-4">
                                        @foreach($selectedProductData['images'] as $idx => $img)
                                            <img x-show="slide === {{ $idx }}" src="{{ $img }}" class="max-w-full max-h-full object-contain">
                                        @endforeach

                                        @if(count($selectedProductData['images']) > 1)
                                            <button @click="slide = (slide - 1 + total) % total" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-surface border border-outline-variant flex items-center justify-center text-on-surface hover:border-on-surface">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                            </button>
                                            <button @click="slide = (slide + 1) % total" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-surface border border-outline-variant flex items-center justify-center text-on-surface hover:border-on-surface">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                            </button>
                                        @endif
                                    </div>

                                    @if(count($selectedProductData['images']) > 1)
                                        <div class="flex space-x-2 mt-4">
                                            @foreach($selectedProductData['images'] as $idx => $img)
                                                <button @click="slide = {{ $idx }}"
                                                        class="h-1.5 transition-all"
                                                        :class="slide === {{ $idx }} ? 'w-8 bg-primary' : 'w-2 bg-outline-variant'"></button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="w-full aspect-square bg-surface border border-outline-variant flex items-center justify-center text-outline-variant">
                                    <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 16H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h12c.55 0 1 .45 1 1v12c0 .55-.45 1-1 1zm-4.5-9L11 14l-2.5-3L5 17h14l-4.5-7z"/></svg>
                                </div>
                            @endif
                        </div>

                        {{-- Right: Info & Comparison --}}
                        <div class="w-full md:w-[55%] flex flex-col p-6 md:p-8 md:border-l border-outline-variant bg-surface md:overflow-y-auto scrollbar-hide">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-3">
                                    <span class="px-2.5 py-1 bg-surface-container-low border border-outline-variant font-mono text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">{{ $selectedProductData['category'] ?: 'General' }}</span>
                                    <span class="px-2.5 py-1 bg-secondary-container text-on-secondary-container font-mono text-[10px] font-bold uppercase tracking-wider">Disponible</span>
                                </div>

                                <h2 class="font-display text-2xl font-bold text-on-surface leading-tight mb-3">
                                    {{ $selectedProductData['name'] }}
                                </h2>

                                <div class="flex items-baseline gap-3 pb-5 mb-5 border-b border-outline-variant">
                                    <div class="font-mono text-2xl font-bold text-primary tabular-nums">
                                        Gs. {{ number_format($selectedProductData['price'], 0, ',', '.') }}
                                    </div>
                                    @if(isset($exchangeRates['USD']))
                                        <div class="font-mono text-sm text-on-surface-variant tabular-nums">
                                            (U$ {{ number_format($selectedProductData['price'] / $exchangeRates['USD'], 0, ',', '.') }})
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-5 mb-6">
                                    @if(($selectedProductData['offers_count'] ?? 0) > 1)
                                        <div class="space-y-3">
                                            <h3 class="font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                                                Comparar en {{ $selectedProductData['offers_count'] }} tiendas
                                            </h3>
                                            <div class="divide-y divide-outline-variant border border-outline-variant">
                                                @foreach($selectedProductData['offers'] as $offer)
                                                    <div class="flex items-center justify-between p-3 {{ $offer['id'] == $selectedProductData['id'] ? 'bg-surface-container-low' : 'bg-surface' }}">
                                                        <div class="flex items-center gap-3 min-w-0">
                                                            <div class="h-9 w-9 bg-surface border border-outline-variant flex items-center justify-center shrink-0 overflow-hidden">
                                                                @if($offer['store_logo'])
                                                                    <img src="{{ $offer['store_logo'] }}" class="h-full w-full object-contain p-0.5">
                                                                @else
                                                                    <span class="font-display text-xs font-bold text-on-surface">{{ substr($offer['store_name'], 0, 1) }}</span>
                                                                @endif
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="font-title text-xs font-semibold text-on-surface truncate">{{ $offer['store_name'] }}</p>
                                                                @if($offer['id'] == $selectedProductData['id'])
                                                                    <span class="font-mono text-[9px] font-bold text-primary uppercase">Mejor Opción</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-3 shrink-0">
                                                            <span class="font-mono text-xs font-bold text-on-surface tabular-nums">Gs. {{ number_format($offer['price'], 0, ',', '.') }}</span>
                                                            <a href="https://wa.me/{{ $offer['whatsapp'] }}?text={{ urlencode('¡Hola! Vi su oferta de ' . $selectedProductData['name'] . ' en ZonaCompras.') }}"
                                                               target="_blank"
                                                               class="px-2.5 py-1.5 bg-secondary text-on-secondary font-label text-[11px] font-semibold hover:bg-on-secondary-container transition-colors">
                                                                WhatsApp
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-between p-3.5 bg-surface-container-low border border-outline-variant">
                                            <div>
                                                <p class="font-mono text-[10px] uppercase tracking-wider text-outline">Tienda Vendedora</p>
                                                <a href="{{ route('stores.public', $selectedProductData['store_slug']) }}" class="font-title text-sm font-semibold text-on-surface hover:text-primary transition-colors">
                                                    {{ $selectedProductData['store_name'] }}
                                                </a>
                                            </div>
                                            <a href="{{ route('stores.public', $selectedProductData['store_slug']) }}" class="font-label text-xs font-semibold text-primary hover:underline underline-offset-4">
                                                Ver tienda →
                                            </a>
                                        </div>
                                    @endif

                                    <div class="space-y-2">
                                        <h4 class="font-mono text-[10px] font-bold text-outline uppercase tracking-wider">Descripción</h4>
                                        <div class="font-body text-sm text-on-surface-variant leading-relaxed">
                                            @if($selectedProductData['description'])
                                                {!! nl2br(e($selectedProductData['description'])) !!}
                                            @else
                                                <p>Consulte los detalles de este producto directamente con la tienda vía WhatsApp.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CTAs --}}
                            <div class="mt-auto pt-4 border-t border-outline-variant flex items-center gap-3">
                                <a href="https://wa.me/{{ $selectedProductData['whatsapp'] }}?text={{ urlencode('¡Hola! Estoy interesado en su producto: ' . $selectedProductData['name'] . '. Vi su tienda en ZonaCompras.') }}"
                                   target="_blank"
                                   class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 bg-secondary hover:bg-on-secondary-container text-on-secondary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                                    <span>Consultar por WhatsApp</span>
                                </a>

                                <button wire:click="toggleWishlist({{ $selectedProductData['id'] }})"
                                        type="button"
                                        title="Guardar en favoritos"
                                        class="w-11 h-11 border flex items-center justify-center rounded-none transition-colors {{ in_array($selectedProductData['id'], $wishlist) ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                                    <svg class="h-5 w-5" fill="{{ in_array($selectedProductData['id'], $wishlist) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .img-zoom-hover { transition: transform 0.5s cubic-bezier(0.2, 0, 0, 1); }
        .group:hover .img-zoom-hover { transform: scale(1.06); }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</div>
