<div class="min-h-screen bg-surface text-on-surface">
    @section('meta_title', 'ZonaCompras - Directorio y Comparador de Precios en Encarnación')
    @section('meta_description', 'Encuentra las mejores tiendas y productos en Encarnación y la región en un solo lugar. Comparador de precios de electrónica, tecnología y más. Contacta directo por WhatsApp.')

    @if(!$search)
    {{-- Main Carousel Section --}}
    @if($slides->isNotEmpty())
    <section class="w-full relative group sm:border-b border-outline-variant bg-surface px-3 pt-3 pb-1 sm:p-0"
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

        <div class="relative w-full h-[126px] sm:h-[340px] md:h-[420px] lg:h-[460px] rounded-xl sm:rounded-none shadow-sm sm:shadow-none overflow-hidden bg-inverse-surface">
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
                        <div x-show="slide.title || slide.desc || slide.link"
                             class="absolute inset-0 bg-gradient-to-r from-inverse-surface/70 via-inverse-surface/30 to-transparent flex items-center">
                            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
                                <div class="max-w-2xl text-left">
                                    <h2 x-show="slide.title" x-text="slide.title" class="font-display text-lg sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-0.5 sm:mb-4 leading-tight tracking-tight drop-shadow"></h2>
                                    <p x-show="slide.desc" x-text="slide.desc" class="font-body text-[11px] sm:text-base md:text-xl text-white/90 mb-2 sm:mb-8 max-w-lg drop-shadow line-clamp-2"></p>

                                    <div x-show="slide.link">
                                        <a :href="slide.link" target="_blank" class="inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3.5 py-1.5 sm:px-7 sm:py-3 bg-primary text-on-primary rounded-lg sm:rounded-none border border-primary font-label text-[11px] sm:text-sm font-semibold hover:bg-primary-container transition-colors">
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

            {{-- Square Editorial Arrows (solo escritorio; en móvil se desliza con el dedo sin tapar el banner) --}}
            <button @click="prev()" aria-label="Anterior" class="hidden sm:flex absolute left-8 top-1/2 -translate-y-1/2 bg-inverse-surface/65 hover:bg-primary w-10 h-10 rounded-none border border-white/20 items-center justify-center text-white transition-all opacity-0 group-hover:opacity-100 z-20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <button @click="next()" aria-label="Siguiente" class="hidden sm:flex absolute right-8 top-1/2 -translate-y-1/2 bg-inverse-surface/65 hover:bg-primary w-10 h-10 rounded-none border border-white/20 items-center justify-center text-white transition-all opacity-0 group-hover:opacity-100 z-20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
            </button>

            {{-- Progress Indicators --}}
            <div class="absolute bottom-2.5 sm:bottom-6 left-1/2 -translate-x-1/2 flex items-center space-x-1.5 sm:space-x-2 z-30">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="activeSlide = index"
                            class="relative h-1 rounded-full sm:rounded-none transition-all duration-300 overflow-hidden"
                            :class="activeSlide === index ? 'w-8 sm:w-14 bg-white/30' : 'w-4 sm:w-8 bg-white/20 hover:bg-white/30'">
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

    {{-- Compact Editorial Hero Fallback (solo cuando no hay slides cargados en el carrusel) --}}
    @if($slides->isEmpty())
    <section class="border-b border-outline-variant bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-3 sm:py-6">
            <div class="bg-inverse-surface text-inverse-on-surface border-l-4 border-primary p-5 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5 max-w-xl">
                    <span class="font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-primary-container block">
                        {{ $globalSettings['hero_kicker'] ?? 'Encarnación · Itapúa · Paraguay' }}
                    </span>
                    <h1 class="font-display text-xl sm:text-3xl font-bold text-white leading-tight tracking-tight">
                        {{ $globalSettings['hero_title'] ?? 'Compara precios reales en Guaraníes al instante' }}
                    </h1>
                    <p class="font-body text-xs sm:text-sm text-surface-container-highest/90">
                        {{ $globalSettings['hero_subtitle'] ?? 'Encuentra productos en comercios verificados y consulta disponibilidad directo por WhatsApp.' }}
                    </p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('stores.public_list') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-container text-on-primary font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                        <span>Explorar tiendas</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Barra Rápida de Categorías con Íconos SVG Minimalistas (visible arriba sin hacer scroll) --}}
    @if(count($categories) > 0)
    <section class="border-b border-outline-variant bg-surface-container-low/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                <button type="button"
                        wire:click="$set('selectedCategory', null)"
                        @click="document.getElementById('novedades')?.scrollIntoView({ behavior: 'smooth', block: 'start' })"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 py-2 border rounded-lg sm:rounded-none font-label text-xs font-semibold transition-colors {{ is_null($selectedCategory) ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Todos</span>
                </button>
                @foreach($categories as $cat)
                    @php
                        $catLower = mb_strtolower($cat);
                        $iconPath = match (true) {
                            str_contains($catLower, 'celul') || str_contains($catLower, 'phone') || str_contains($catLower, 'móvil') => 'M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3',
                            str_contains($catLower, 'audio') || str_contains($catLower, 'auric') => 'M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z',
                            str_contains($catLower, 'gam') || str_contains($catLower, 'consol') => 'M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 01-.657.643 48.39 48.39 0 01-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 01-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 00-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 01-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 00.657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 01-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.4.604-.4.959v0c0 .333.277.599.61.58a48.1 48.1 0 005.427-.63 48.05 48.05 0 00.582-4.717.532.532 0 00-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.96.401v0a.656.656 0 00.658-.663 48.422 48.422 0 00-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 01-.61-.58v0z',
                            str_contains($catLower, 'inform') || str_contains($catLower, 'note') || str_contains($catLower, 'compu') => 'M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25',
                            str_contains($catLower, 'tv') || str_contains($catLower, 'telev') => 'M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125z',
                            str_contains($catLower, 'perfum') || str_contains($catLower, 'bellez') => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z',
                            default => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z M6 6h.008v.008H6V6z',
                        };
                    @endphp
                    <button type="button"
                            wire:click="selectCategory('{{ addslashes($cat) }}')"
                            @click="document.getElementById('novedades')?.scrollIntoView({ behavior: 'smooth', block: 'start' })"
                            class="shrink-0 inline-flex items-center gap-2 px-3.5 py-2 border rounded-lg sm:rounded-none font-label text-xs font-semibold transition-colors {{ $selectedCategory === $cat ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}" />
                        </svg>
                        <span>{{ $cat }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Glanceable Editorial Directory Metrics Bar (solo escritorio para no saturar primera pantalla móvil) --}}
    <section class="hidden md:block border-b border-outline-variant bg-surface-container-low">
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
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-outline-variant pb-5 mb-6">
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

        {{-- Ordenar resultados (Menor precio / Mayor precio / Más tiendas) --}}
        @if(count($matchingProducts) > 1)
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-5 mb-2">
                <span class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant shrink-0 mr-1">Ordenar:</span>
                <button type="button" wire:click="$set('sortBy', 'price_asc')" class="shrink-0 px-3 py-1.5 border font-label text-xs font-semibold transition-colors {{ $sortBy === 'price_asc' ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                    Menor precio
                </button>
                <button type="button" wire:click="$set('sortBy', 'price_desc')" class="shrink-0 px-3 py-1.5 border font-label text-xs font-semibold transition-colors {{ $sortBy === 'price_desc' ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                    Mayor precio
                </button>
                <button type="button" wire:click="$set('sortBy', 'offers_desc')" class="shrink-0 px-3 py-1.5 border font-label text-xs font-semibold transition-colors {{ $sortBy === 'offers_desc' ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
                    Más tiendas
                </button>
            </div>
        @endif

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
    {{-- Tiendas Destacadas (compacto y deslizable en móvil, sin flechas innecesarias en celular) --}}
    @if($featuredStores->isNotEmpty())
    <section id="tiendas" class="border-b border-outline-variant bg-surface py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4 sm:gap-6"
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
            <div class="flex items-end justify-between gap-4 border-b border-outline-variant pb-3">
                <div class="flex flex-col gap-0.5">
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">SELECCIÓN VERIFICADA</span>
                    <h2 class="font-headline text-xl md:text-2xl font-bold text-on-surface tracking-tight">Tiendas Destacadas</h2>
                </div>
                <div class="hidden sm:flex items-center gap-2">
                    <button @click="prev()" type="button" aria-label="Anterior tienda destacada" class="inline-flex items-center justify-center w-9 h-9 bg-surface text-on-surface rounded-none border border-outline-variant hover:border-on-surface hover:bg-surface-container-low transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <button @click="next()" type="button" aria-label="Siguiente tienda destacada" class="inline-flex items-center justify-center w-9 h-9 bg-surface text-on-surface rounded-none border border-outline-variant hover:border-on-surface hover:bg-surface-container-low transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
                <a href="{{ route('stores.public_list') }}" class="sm:hidden font-mono text-[11px] font-bold uppercase tracking-wider text-primary">
                    Ver todas →
                </a>
            </div>

            {{-- Featured Stores Track (82% ancho en móvil para mostrar que se puede deslizar) --}}
            <div x-ref="carousel"
                 @scroll.debounce.100ms="updateStatus()"
                 class="flex overflow-x-auto gap-3 sm:gap-6 pb-1 snap-x snap-mandatory no-scrollbar">
                @foreach($featuredStores as $store)
                <div class="flex-shrink-0 w-[86%] sm:w-[calc(50%-12px)] snap-start">
                    <a href="{{ route('stores.public', $store->slug) }}"
                       class="h-full bg-surface border border-outline-variant rounded-xl sm:rounded-none p-3.5 sm:p-5 flex items-center justify-between gap-3 transition-colors hover:border-on-surface hover:bg-surface-container-low/50 group cursor-pointer">
                        <div class="flex items-center gap-3.5 sm:gap-4 min-w-0 flex-1">
                            <x-store-logo :store="$store" class="w-12 h-12 sm:w-14 sm:h-14" text="text-base sm:text-lg" />
                            <div class="flex flex-col gap-1 min-w-0 flex-1">
                                <h3 class="font-title text-sm sm:text-base font-semibold text-on-surface group-hover:text-primary transition-colors truncate">{{ $store->name }}</h3>
                                <p class="font-mono text-[10px] sm:text-[11px] uppercase tracking-wider text-on-surface-variant truncate">
                                    {{ $store->zone->name ?? 'Encarnación' }} · {{ $store->category->name ?? 'Comercio' }}
                                </p>
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-flex items-center px-1.5 py-px bg-primary text-on-primary rounded sm:rounded-none font-mono text-[9px] sm:text-[10px] font-bold uppercase tracking-wider">
                                        Destacada
                                    </span>
                                    @if($store->is_demo)
                                        <span class="hidden sm:inline-flex items-center px-1.5 py-0.5 bg-surface-container text-on-surface-variant border border-outline-variant rounded-none font-mono text-[9px] uppercase tracking-wider">
                                            MUESTRA
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="hidden sm:inline font-label text-xs font-semibold text-on-surface group-hover:text-primary underline underline-offset-4 shrink-0 whitespace-nowrap transition-colors">
                            Ver tienda →
                        </span>
                        <svg class="sm:hidden h-4 w-4 text-on-surface-variant group-hover:text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Nuevas Tiendas (Carrusel horizontal en móvil sin huecos vacíos, grid de 5 cols en PC) --}}
    @if($latestStores->isNotEmpty())
    <section class="border-b border-outline-variant bg-surface-container-low py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4 sm:gap-6">
            <div class="flex items-end justify-between gap-4">
                <div class="flex flex-col gap-0.5 sm:gap-1">
                    <span class="font-mono text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">RECIÉN SUMADAS AL DIRECTORIO</span>
                    <h2 class="font-headline text-xl sm:text-2xl md:text-3xl font-bold text-on-surface tracking-tight">Nuevas Tiendas</h2>
                </div>
                <a href="{{ route('stores.public_list') }}" class="sm:hidden font-mono text-[11px] font-bold uppercase tracking-wider text-primary shrink-0">
                    Ver todas →
                </a>
                <a href="{{ route('stores.public_list') }}" class="hidden sm:inline-flex items-center justify-center gap-2 px-4 py-2 bg-surface text-on-surface rounded-none border border-on-surface font-label text-xs font-semibold uppercase tracking-wider hover:bg-on-surface hover:text-surface transition-colors">
                    <span>Ver más tiendas</span>
                    <span>→</span>
                </a>
            </div>

            <div class="flex overflow-x-auto gap-3 pb-1 snap-x snap-mandatory no-scrollbar sm:grid sm:grid-cols-3 lg:grid-cols-5 sm:gap-0 sm:pb-0 sm:overflow-visible sm:border-t sm:border-l border-outline-variant items-stretch">
                @foreach($latestStores as $store)
                <a href="{{ route('stores.public', $store->slug) }}"
                   class="flex-shrink-0 w-[42%] sm:w-auto snap-start h-full bg-surface border sm:border-0 sm:border-r sm:border-b border-outline-variant rounded-xl sm:rounded-none p-3.5 sm:p-5 flex flex-col justify-between gap-3 sm:gap-5 transition hover:bg-surface-container active:scale-[0.98] group">
                    <x-store-logo :store="$store" class="w-11 h-11" text="text-sm sm:text-base" />
                    <header class="flex flex-col gap-0.5 sm:gap-1">
                        <h3 class="font-title text-xs sm:text-sm font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-2 leading-snug min-h-[2rem] sm:min-h-0">{{ $store->name }}</h3>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant truncate">{{ $store->zone->name ?? 'Encarnación' }}</p>
                    </header>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Novedades + Right Sidebar (2 columnas en móvil para mostrar productos al instante) --}}
    <section id="novedades" class="border-b border-outline-variant bg-surface py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                {{-- Left Column: Novedades --}}
                <div class="flex-1 w-full">
                    <div class="flex items-end justify-between gap-4 border-b border-outline-variant pb-3 mb-5">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">CATÁLOGO RECIENTE</span>
                            <h2 class="font-headline text-xl md:text-3xl font-bold text-on-surface tracking-tight">{{ $selectedCategory ?: 'Novedades' }}</h2>
                        </div>
                        <a href="{{ route('stores.public_list') }}" class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary hover:underline underline-offset-4 shrink-0">
                            Ver todas →
                        </a>
                    </div>

                    <div wire:loading.class="opacity-50 pointer-events-none" wire:target="selectCategory,selectedCategory" class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6 items-stretch transition-opacity">
                        @forelse($latestProducts as $product)
                        <article wire:click="openProduct({{ $product->id }})"
                                 tabindex="0"
                                 role="button"
                                 @keydown.enter="if ($event.target === $el) $wire.openProduct({{ $product->id }})"
                                 class="h-full bg-surface border border-outline-variant rounded-xl sm:rounded-none overflow-hidden flex flex-col justify-between transition-colors hover:border-on-surface focus:outline-none focus:ring-2 focus:ring-primary group cursor-pointer">
                            <div>
                                {{-- Product Image --}}
                                <div class="relative bg-surface-container-low border-b border-outline-variant aspect-[4/3] overflow-hidden p-2.5 sm:p-4 flex items-center justify-center">
                                    @php $imageUrl = $product->getImageUrl(); @endphp
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain img-zoom-hover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-outline-variant">
                                            <svg class="w-12 h-12 sm:w-14 sm:h-14" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 16H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h12c.55 0 1 .45 1 1v12c0 .55-.45 1-1 1zm-4.5-9L11 14l-2.5-3L5 17h14l-4.5-7z"/></svg>
                                        </div>
                                    @endif

                                    @if($product->stock <= 0)
                                        <span class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-outline text-white font-mono text-[9px] sm:text-[10px] font-bold px-1.5 sm:px-2 py-0.5 rounded sm:rounded-none uppercase tracking-wider z-10">
                                            Agotado
                                        </span>
                                    @elseif($product->created_at && $product->created_at->gt(now()->subDays(7)))
                                        <span class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-primary text-on-primary font-mono text-[9px] sm:text-[10px] font-bold px-1.5 sm:px-2 py-0.5 rounded sm:rounded-none uppercase tracking-wider z-10">
                                            NUEVO
                                        </span>
                                    @endif

                                    {{-- Wishlist Button --}}
                                    <button wire:click.stop="toggleWishlist({{ $product->id }})"
                                            type="button"
                                            aria-label="Guardar en favoritos"
                                            class="absolute top-2 right-2 sm:top-3 sm:right-3 z-10 w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-none bg-surface border border-outline-variant flex items-center justify-center transition-colors hover:border-on-surface {{ in_array($product->id, $wishlist) ? 'text-primary border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                                        <svg class="h-4 w-4" fill="{{ in_array($product->id, $wishlist) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                        </svg>
                                    </button>
                                </div>

                                {{-- Product Info --}}
                                <div class="p-3 sm:p-4 flex flex-col gap-1">
                                    <span class="font-mono text-[10px] sm:text-[11px] uppercase tracking-wider text-on-surface-variant truncate">
                                        {{ $product->category ?: 'General' }}
                                    </span>
                                    <h4 class="font-title text-xs sm:text-base font-semibold text-on-surface line-clamp-2 leading-snug min-h-[2.25rem] sm:min-h-[2.75rem] group-hover:text-primary transition-colors capitalize">
                                        {{ $product->name }}
                                    </h4>

                                    {{-- Main Price --}}
                                    <p class="font-mono text-sm sm:text-lg font-bold text-on-surface tabular-nums pt-0.5 whitespace-nowrap">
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
                            <footer class="px-3 py-2.5 sm:px-4 sm:py-3 bg-surface-container-low border-t border-outline-variant flex items-center justify-between gap-2">
                                <div class="flex flex-col min-w-0">
                                    <span class="hidden sm:inline font-mono text-[10px] uppercase tracking-wider text-outline">TIENDA</span>
                                    <a href="{{ route('stores.public', $product->store->slug) }}"
                                       onclick="event.stopPropagation()"
                                       class="font-body text-[11px] sm:text-xs font-semibold text-on-surface hover:text-primary transition-colors truncate">
                                        {{ $product->store->name }}
                                    </a>
                                </div>
                                @php
                                    $wa = $product->store->contact?->whatsapp_clean ?? '';
                                @endphp
                                @if($wa)
                                    <a href="https://wa.me/{{ $wa }}?text={{ urlencode('¡Hola! Vi su producto ' . $product->name . ' en ZonaCompras.') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       onclick="event.stopPropagation()"
                                       aria-label="Consultar por WhatsApp"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 sm:px-3 bg-secondary text-on-secondary rounded-lg sm:rounded-none font-label text-[11px] sm:text-xs font-semibold hover:bg-on-secondary-container transition-colors shrink-0">
                                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                                        <span class="hidden sm:inline">WhatsApp</span>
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

                {{-- Right Column: Vertical Banner en PC (265px) y tarjeta compacta horizontal en móvil --}}
                <aside class="w-full lg:w-[265px] shrink-0">
                    <div class="space-y-4 lg:space-y-6">
                        @php
                            $adContactHref = $contactWhatsapp
                                ? 'https://wa.me/' . $contactWhatsapp . '?text=' . urlencode('¡Hola! Quiero consultar planes para anunciar mi comercio en ZonaCompras.')
                                : route('register');
                            $adIsExternal = (bool) $contactWhatsapp;
                        @endphp
                        <div class="w-full lg:max-w-[265px] mx-auto bg-inverse-surface rounded-xl sm:rounded-none overflow-hidden border border-inverse-surface group">
                            @if($sidebarBanner)
                                <a href="{{ $sidebarBanner->link ?: $adContactHref }}" {{ ($sidebarBanner->link && $sidebarBanner->link !== '#') || $adIsExternal ? 'target="_blank" rel="noopener noreferrer"' : '' }} class="flex flex-row lg:flex-col items-stretch">
                                    <img src="{{ asset('storage/' . $sidebarBanner->image_path) }}" alt="{{ $sidebarBanner->title ?: 'Ofertas de la Semana' }}" loading="lazy" decoding="async" class="w-28 sm:w-36 lg:w-full h-32 sm:h-36 lg:h-[460px] object-cover shrink-0 transition duration-700 group-hover:scale-105">
                                    <div class="flex-1 p-3.5 sm:p-4 lg:p-5 bg-inverse-surface lg:border-t border-white/10 flex flex-col justify-center">
                                        <span class="font-mono text-[9px] lg:text-[10px] font-bold uppercase tracking-[0.2em] text-secondary-container block mb-1">Publicidad</span>
                                        <h3 class="font-display text-sm sm:text-base lg:text-lg font-bold text-white leading-snug mb-2.5 lg:mb-3 line-clamp-2">{{ $sidebarBanner->title ?: '¿Quieres anunciar aquí?' }}</h3>
                                        <span class="w-full inline-flex items-center justify-center px-3 lg:px-4 py-2 lg:py-2.5 bg-primary text-on-primary rounded-none font-label text-[11px] lg:text-xs font-semibold uppercase tracking-wider group-hover:bg-primary-container transition-colors">
                                            {{ $sidebarBanner->link && $sidebarBanner->link !== '#' ? 'Ver Más →' : 'Anúnciate aquí →' }}
                                        </span>
                                    </div>
                                </a>
                            @else
                                <div class="p-4 lg:p-5 bg-inverse-surface flex flex-col sm:flex-row lg:flex-col sm:items-center lg:items-stretch justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-[9px] lg:text-[10px] font-bold uppercase tracking-[0.2em] text-secondary-container block mb-1">Espacio Publicitario</span>
                                        <h3 class="font-display text-sm sm:text-base lg:text-lg font-bold text-white leading-snug">¿Quieres anunciar tu comercio aquí?</h3>
                                    </div>
                                    <a href="{{ $adContactHref }}" {{ $adIsExternal ? 'target="_blank" rel="noopener noreferrer"' : '' }} class="w-full sm:w-auto lg:w-full shrink-0 inline-flex items-center justify-center px-4 py-2 lg:py-2.5 bg-primary text-on-primary rounded-none font-label text-[11px] lg:text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                                        Consultar Planes →
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Square Commerce Banners (2 columnas compactas en móvil, 265x265 en PC) --}}
                        @if($squareBanners->isNotEmpty())
                            <div class="grid grid-cols-2 lg:grid-cols-1 gap-3 lg:gap-6">
                                @foreach($squareBanners as $sqBanner)
                                    @php
                                        $sqDefaultLink = $contactWhatsapp
                                            ? 'https://wa.me/' . $contactWhatsapp . '?text=' . urlencode('¡Hola! Quiero consultar para publicar mi comercio en el espacio publicitario de ZonaCompras.')
                                            : '#';
                                        $sqHref = ($sqBanner->link && $sqBanner->link !== '#') ? $sqBanner->link : $sqDefaultLink;
                                        $sqExternal = $sqHref !== '#';
                                    @endphp
                                    <div class="relative aspect-square w-full lg:w-[265px] lg:h-[265px] mx-auto bg-surface-container-low rounded-xl sm:rounded-none overflow-hidden border border-outline-variant hover:border-on-surface transition-colors group">
                                        <a href="{{ $sqHref }}" {{ $sqExternal ? 'target="_blank"' : '' }} class="block w-full h-full relative">
                                            <img src="{{ asset('storage/' . $sqBanner->image_path) }}" alt="{{ $sqBanner->title ?: 'Publicidad de comercio' }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                                            @if($sqBanner->title)
                                                <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 via-inverse-surface/30 to-transparent flex flex-col justify-end p-3 lg:p-5">
                                                    <span class="font-mono text-[9px] lg:text-[10px] font-bold uppercase tracking-[0.2em] text-secondary-container mb-0.5 lg:mb-1">Espacio Comercial</span>
                                                    <h4 class="font-display text-sm lg:text-xl font-bold text-white leading-tight mb-2 lg:mb-3 line-clamp-2">{{ $sqBanner->title }}</h4>
                                                    <span class="inline-flex items-center justify-center px-2.5 lg:px-4 py-1.5 lg:py-2 bg-surface text-on-surface rounded-none font-label text-[10px] lg:text-[11px] font-semibold uppercase tracking-wider group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                                        {{ ($sqBanner->link && $sqBanner->link !== '#') ? 'Visitar Comercio' : 'Anunciar mi negocio' }}
                                                    </span>
                                                </div>
                                            @endif
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>
    @endif

    {{-- Product Detail & Price Comparison Modal (Bottom-Sheet en móvil, Editorial en PC) --}}
    @if($showModal && $selectedProductData)
        <div class="fixed inset-0 z-[200] overflow-hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end sm:items-center justify-center min-h-screen p-0 sm:p-4 text-center">
                <div class="fixed inset-0 bg-inverse-surface/60 backdrop-blur-sm transition-opacity" wire:click="closeModal" aria-hidden="true"></div>

                <div class="w-full sm:max-w-3xl bg-surface rounded-t-2xl sm:rounded-none text-left overflow-hidden shadow-2xl transform transition-all border-t sm:border border-outline-variant sm:border-on-surface relative z-10 max-h-[88vh] sm:max-h-[90vh] flex flex-col">
                    {{-- Barra superior móvil (indicador bottom-sheet) --}}
                    <div class="sm:hidden pt-2.5 pb-1 flex justify-center bg-surface-container-low shrink-0" wire:click="closeModal">
                        <span class="w-10 h-1 rounded-full bg-outline-variant"></span>
                    </div>

                    <div class="absolute top-3.5 right-3.5 sm:top-4 sm:right-4 z-50">
                        <button wire:click="closeModal" aria-label="Cerrar" class="h-9 w-9 sm:h-10 sm:w-10 bg-surface/95 hover:bg-on-surface text-on-surface hover:text-surface border border-outline-variant hover:border-on-surface rounded-full sm:rounded-none flex items-center justify-center shadow-sm sm:shadow-none transition-colors">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="flex flex-col md:flex-row flex-1 overflow-y-auto md:overflow-hidden">
                        {{-- Left: Image Gallery --}}
                        <div class="w-full md:w-[45%] bg-surface-container-low flex flex-col items-center justify-center p-4 sm:p-6 md:p-8 relative shrink-0">
                            @if(!empty($selectedProductData['images']))
                                <div x-data="{ slide: 0, total: {{ count($selectedProductData['images']) }} }" class="w-full h-full flex flex-col items-center">
                                    <div class="relative w-full max-h-[220px] sm:max-h-none aspect-[4/3] sm:aspect-square flex items-center justify-center bg-surface rounded-xl sm:rounded-none border border-outline-variant p-3 sm:p-4">
                                        @foreach($selectedProductData['images'] as $idx => $img)
                                            <img x-show="slide === {{ $idx }}" src="{{ $img }}" alt="{{ $selectedProductData['name'] }}" class="max-w-full max-h-full object-contain">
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
                        <div class="w-full md:w-[55%] flex flex-col p-5 sm:p-6 md:p-8 md:border-l border-outline-variant bg-surface md:overflow-y-auto scrollbar-hide">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-2.5 sm:mb-3">
                                    <span class="px-2.5 py-1 bg-surface-container-low border border-outline-variant rounded sm:rounded-none font-mono text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">{{ $selectedProductData['category'] ?: 'General' }}</span>
                                    <span class="px-2.5 py-1 bg-secondary-container text-on-secondary-container rounded sm:rounded-none font-mono text-[10px] font-bold uppercase tracking-wider">Disponible</span>
                                </div>

                                <h2 id="modal-title" class="font-display text-xl sm:text-2xl font-bold text-on-surface leading-tight mb-2.5 sm:mb-3">
                                    {{ $selectedProductData['name'] }}
                                </h2>

                                <div class="flex items-baseline gap-3 pb-4 mb-4 sm:pb-5 sm:mb-5 border-b border-outline-variant">
                                    <div class="font-mono text-2xl font-bold text-primary tabular-nums">
                                        Gs. {{ number_format($selectedProductData['price'], 0, ',', '.') }}
                                    </div>
                                    @if(isset($exchangeRates['USD']) && $exchangeRates['USD'] > 0)
                                        <div class="font-mono text-sm text-on-surface-variant tabular-nums">
                                            (U$ {{ number_format($selectedProductData['price'] / $exchangeRates['USD'], 0, ',', '.') }})
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-4 sm:space-y-5 mb-5 sm:mb-6">
                                    @if(($selectedProductData['offers_count'] ?? 0) > 1)
                                        <div class="space-y-2.5 sm:space-y-3">
                                            <h3 class="font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                                                Comparar en {{ $selectedProductData['offers_count'] }} tiendas
                                            </h3>
                                            <div class="divide-y divide-outline-variant border border-outline-variant rounded-xl sm:rounded-none overflow-hidden">
                                                @foreach($selectedProductData['offers'] as $offer)
                                                    @php
                                                        $isModalDemoLogo = empty($offer['store_logo']) || str_contains((string) $offer['store_logo'], 'demo-stores/') || str_contains((string) $offer['store_logo'], 'muestra/');
                                                        $mWords = preg_split('/\s+/', trim($offer['store_name']));
                                                        $mInitials = mb_strtoupper(mb_substr($mWords[0] ?? '', 0, 1) . mb_substr($mWords[1] ?? '', 0, 1));
                                                    @endphp
                                                    <div class="flex items-center justify-between p-3 {{ $offer['id'] == $selectedProductData['id'] ? 'bg-surface-container-low' : 'bg-surface' }}">
                                                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                                            <div class="h-9 w-9 rounded-lg sm:rounded-none {{ $isModalDemoLogo ? 'bg-primary/10 text-primary' : 'bg-surface text-on-surface' }} border border-outline-variant flex items-center justify-center shrink-0 overflow-hidden">
                                                                @if(! $isModalDemoLogo)
                                                                    <img src="{{ $offer['store_logo'] }}" alt="{{ $offer['store_name'] }}" class="h-full w-full object-contain p-0.5">
                                                                @else
                                                                    <span class="font-display text-xs font-bold">{{ $mInitials }}</span>
                                                                @endif
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="font-title text-xs font-semibold text-on-surface truncate">{{ $offer['store_name'] }}</p>
                                                                @if($offer['id'] == $selectedProductData['id'])
                                                                    <span class="font-mono text-[9px] font-bold text-primary uppercase">Mejor Opción</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                                                            <span class="font-mono text-xs font-bold text-on-surface tabular-nums">Gs. {{ number_format($offer['price'], 0, ',', '.') }}</span>
                                                            <a href="https://wa.me/{{ $offer['whatsapp'] }}?text={{ urlencode('¡Hola! Vi su oferta de ' . $selectedProductData['name'] . ' en ZonaCompras.') }}"
                                                               target="_blank"
                                                               class="px-2.5 py-1.5 bg-secondary text-on-secondary rounded-lg sm:rounded-none font-label text-[11px] font-semibold hover:bg-on-secondary-container transition-colors">
                                                                WhatsApp
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-between p-3.5 bg-surface-container-low border border-outline-variant rounded-xl sm:rounded-none">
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

                            {{-- CTAs fijos abajo con margen de safe-area en móvil --}}
                            <div style="padding-bottom: max(0px, env(safe-area-inset-bottom, 0px));" class="mt-auto pt-4 border-t border-outline-variant flex items-center gap-2.5 sm:gap-3 bg-surface sticky bottom-0">
                                <a href="https://wa.me/{{ $selectedProductData['whatsapp'] }}?text={{ urlencode('¡Hola! Estoy interesado en su producto: ' . $selectedProductData['name'] . '. Vi su tienda en ZonaCompras.') }}"
                                   target="_blank"
                                   class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 bg-secondary hover:bg-on-secondary-container text-on-secondary rounded-xl sm:rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                                    <span>Consultar por WhatsApp</span>
                                </a>

                                <button wire:click="toggleWishlist({{ $selectedProductData['id'] }})"
                                        type="button"
                                        title="Guardar en favoritos"
                                        class="w-11 h-11 border flex items-center justify-center rounded-xl sm:rounded-none transition-colors shrink-0 {{ in_array($selectedProductData['id'], $wishlist) ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface' }}">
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
