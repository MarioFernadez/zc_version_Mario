<div class="min-h-screen bg-surface text-on-surface">
    {{-- Header compacto en móvil --}}
    <div class="border-b border-outline-variant bg-surface py-5 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-2 sm:gap-4">
            <div class="flex flex-col gap-1 sm:gap-2">
                <nav class="flex items-center gap-2 font-mono text-[10px] sm:text-[11px] uppercase tracking-wider text-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Inicio</a>
                    <span class="text-outline">/</span>
                    <span class="text-on-surface font-bold">Mis Favoritos</span>
                </nav>
                <h1 class="font-display text-2xl sm:text-3xl md:text-5xl font-bold text-on-surface tracking-tight">Mis Favoritos</h1>
                <p class="font-body text-xs sm:text-base text-on-surface-variant">Productos que guardaste para comparar o consultar después.</p>
            </div>
            <a href="{{ route('home') }}" class="hidden sm:inline-block font-label text-xs font-semibold text-on-surface hover:text-primary underline underline-offset-4">
                ← Seguir explorando
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
        @if(empty($products) || count($products) === 0)
            <div class="flex flex-col items-center justify-center py-12 sm:py-20 bg-surface-container-low border border-outline-variant rounded-xl sm:rounded-none px-6 text-center">
                <div class="h-14 w-14 bg-surface border border-outline-variant rounded-full sm:rounded-none flex items-center justify-center text-primary mb-4">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                </div>
                <h3 class="font-headline text-xl sm:text-2xl font-bold text-on-surface mb-2">Aún no tienes favoritos</h3>
                <p class="font-body text-xs sm:text-sm text-on-surface-variant max-w-sm mb-6">Explora el directorio y toca el corazón de cualquier producto para guardarlo aquí.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary text-on-primary rounded-lg sm:rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                    Explorar productos →
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 items-stretch">
                @foreach($products as $product)
                    <article wire:key="wishlist-pro-{{ $product->id }}" wire:click="openProduct({{ $product->id }})" class="h-full bg-surface border border-outline-variant rounded-xl sm:rounded-none overflow-hidden flex flex-col justify-between hover:border-on-surface transition-colors group cursor-pointer">
                        <div>
                            <div class="relative aspect-[4/3] overflow-hidden bg-surface-container-low border-b border-outline-variant p-4 flex items-center justify-center">
                                @php $imageUrl = $product->getImageUrl(); @endphp
                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <svg class="w-12 h-12 text-outline-variant" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 16H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h12c.55 0 1 .45 1 1v12c0 .55-.45 1-1 1zm-4.5-9L11 14l-2.5-3L5 17h14l-4.5-7z"/></svg>
                                @endif

                                <button wire:click.stop="toggleWishlist({{ $product->id }})" type="button" title="Quitar de favoritos" class="absolute top-2 right-2 sm:top-3 sm:right-3 z-10 h-9 w-9 rounded-lg sm:rounded-none bg-surface border border-primary text-primary flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4 flex flex-col gap-1.5">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">{{ $product->category ?: 'General' }}</span>
                                <h4 class="font-title text-sm font-semibold text-on-surface line-clamp-2 capitalize min-h-[2.5rem] group-hover:text-primary transition-colors">{{ $product->name }}</h4>
                                <p class="font-mono text-lg font-bold text-on-surface tabular-nums pt-1">
                                    Gs. {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <footer class="px-4 py-3 bg-surface-container-low border-t border-outline-variant flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-outline block">Tienda</span>
                                <a href="{{ route('stores.public', $product->store->slug) }}" onclick="event.stopPropagation()" class="font-body text-xs font-semibold text-on-surface hover:text-primary truncate block">
                                    {{ $product->store->name }}
                                </a>
                            </div>
                            @php $wa = $product->store->contact?->whatsapp_clean ?? ''; @endphp
                            <a href="https://wa.me/{{ $wa }}?text={{ urlencode('¡Hola! Vi su producto ' . $product->name . ' en ZonaCompras.') }}" target="_blank" onclick="event.stopPropagation()" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary text-on-secondary rounded-none font-label text-xs font-semibold hover:bg-on-secondary-container transition-colors shrink-0">
                                <span>WhatsApp</span>
                            </a>
                        </footer>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Product Detail Modal (Bottom-Sheet en móvil) --}}
    @if($showModal && $selectedProductData)
    <div class="fixed inset-0 z-[200] overflow-hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end sm:items-center justify-center min-h-screen p-0 sm:p-4 text-center">
            <div class="fixed inset-0 bg-inverse-surface/60 backdrop-blur-sm transition-opacity" wire:click="closeModal" aria-hidden="true"></div>
            <div class="w-full sm:max-w-3xl bg-surface rounded-t-2xl sm:rounded-none text-left overflow-hidden shadow-2xl transform transition-all border-t sm:border border-outline-variant sm:border-on-surface relative z-10 max-h-[88vh] sm:max-h-[90vh] flex flex-col">
                <div class="sm:hidden pt-2.5 pb-1 flex justify-center bg-surface-container-low shrink-0" wire:click="closeModal">
                    <span class="w-10 h-1 rounded-full bg-outline-variant"></span>
                </div>
                <div class="absolute top-3.5 right-3.5 sm:top-4 sm:right-4 z-50">
                    <button wire:click="closeModal" aria-label="Cerrar" class="h-9 w-9 sm:h-10 sm:w-10 bg-surface/95 hover:bg-on-surface text-on-surface hover:text-surface border border-outline-variant hover:border-on-surface rounded-full sm:rounded-none flex items-center justify-center shadow-sm sm:shadow-none transition-colors">
                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="flex flex-col md:flex-row flex-1 overflow-y-auto md:overflow-hidden">
                    <div class="w-full md:w-[45%] bg-surface-container-low flex flex-col items-center justify-center p-4 sm:p-6 md:p-8 relative shrink-0">
                        @if(!empty($selectedProductData['images']))
                            <div x-data="{ slide: 0, total: {{ count($selectedProductData['images']) }} }" class="w-full h-full flex flex-col items-center">
                                <div class="relative w-full max-h-[220px] sm:max-h-none aspect-[4/3] sm:aspect-square flex items-center justify-center bg-surface rounded-xl sm:rounded-none border border-outline-variant p-3 sm:p-4">
                                    @foreach($selectedProductData['images'] as $idx => $img)
                                        <img x-show="slide === {{ $idx }}" src="{{ $img }}" alt="{{ $selectedProductData['name'] }}" class="max-w-full max-h-full object-contain">
                                    @endforeach
                                    @if(count($selectedProductData['images']) > 1)
                                        <button @click="slide = (slide - 1 + total) % total" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-surface border border-outline-variant flex items-center justify-center text-on-surface">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                        </button>
                                        <button @click="slide = (slide + 1) % total" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-surface border border-outline-variant flex items-center justify-center text-on-surface">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="w-full md:w-[55%] flex flex-col p-6 md:p-8 md:border-l border-outline-variant bg-surface md:overflow-y-auto">
                        <div class="flex-1">
                            <span class="px-2.5 py-1 bg-surface-container-low border border-outline-variant font-mono text-[10px] font-bold uppercase tracking-wider text-on-surface-variant mb-3 inline-block">{{ $selectedProductData['category'] ?: 'General' }}</span>
                            <h2 class="font-display text-2xl font-bold text-on-surface leading-tight mb-3">{{ $selectedProductData['name'] }}</h2>
                            <div class="font-mono text-2xl font-bold text-primary tabular-nums pb-5 mb-5 border-b border-outline-variant">
                                Gs. {{ number_format($selectedProductData['price'], 0, ',', '.') }}
                            </div>

                            <div class="flex items-center justify-between p-3.5 bg-surface-container-low border border-outline-variant rounded-xl sm:rounded-none mb-6">
                                <div>
                                    <p class="font-mono text-[10px] uppercase tracking-wider text-outline">Tienda</p>
                                    <a href="{{ route('stores.public', $selectedProductData['store_slug']) }}" class="font-title text-sm font-semibold text-on-surface hover:text-primary">{{ $selectedProductData['store_name'] }}</a>
                                </div>
                                <a href="{{ route('stores.public', $selectedProductData['store_slug']) }}" class="font-label text-xs font-semibold text-primary hover:underline underline-offset-4">Ver tienda →</a>
                            </div>
                        </div>

                        <div style="padding-bottom: max(0px, env(safe-area-inset-bottom, 0px));" class="mt-auto pt-4 border-t border-outline-variant flex items-center gap-2.5 sm:gap-3 bg-surface sticky bottom-0">
                            <a href="https://wa.me/{{ $selectedProductData['whatsapp'] }}?text={{ urlencode('¡Hola! Vi su ' . $selectedProductData['name'] . ' en mis favoritos.') }}" target="_blank" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 bg-secondary hover:bg-on-secondary-container text-on-secondary rounded-xl sm:rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                Consultar por WhatsApp
                            </a>
                            <button wire:click="toggleWishlist({{ $selectedProductData['id'] }})" type="button" class="w-11 h-11 rounded-xl sm:rounded-none bg-primary text-on-primary border border-primary flex items-center justify-center shrink-0">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
