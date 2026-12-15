<div class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-outline-variant pb-5 mb-8">
            <div>
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">GESTIÓN COMERCIAL</span>
                <h2 class="font-display text-3xl font-bold text-on-surface mt-1">Mis Tiendas</h2>
            </div>
            <a href="{{ route('stores.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary hover:bg-primary-container text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                + Nueva Tienda
            </a>
        </div>

        @if($stores->isEmpty())
            <div class="bg-surface border border-outline-variant p-16 text-center">
                <p class="font-headline text-xl font-bold text-on-surface">Aún no tienes tiendas registradas</p>
                <p class="font-body text-sm text-on-surface-variant mt-2">Crea tu primera tienda para publicar tus productos y contacto de WhatsApp.</p>
                <a href="{{ route('stores.create') }}" class="mt-6 inline-flex items-center px-6 py-3 bg-primary hover:bg-primary-container text-on-primary font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                    Crear mi primera tienda →
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach($stores as $store)
                    <article class="bg-surface border border-outline-variant rounded-none hover:border-on-surface transition-colors flex flex-col justify-between h-full">
                        <div class="p-6 space-y-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="h-16 w-16 bg-surface-container-low border border-outline-variant flex items-center justify-center overflow-hidden shrink-0">
                                    @if($store->logo)
                                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" class="w-full h-full object-contain p-1.5">
                                    @else
                                        <span class="font-display text-xl font-bold text-on-surface">{{ strtoupper(substr($store->name, 0, 2)) }}</span>
                                    @endif
                                </div>
                                <span class="font-mono uppercase tracking-wider font-bold text-[10px] px-2.5 py-1 {{ $store->status === 'approved' ? 'bg-secondary-container text-on-secondary-container' : ($store->status === 'rejected' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface') }}">
                                    {{ $store->status === 'approved' ? 'Aprobada' : ($store->status === 'rejected' ? 'Rechazada' : 'Pendiente') }}
                                </span>
                            </div>

                            <div>
                                <h3 class="font-title text-lg font-semibold text-on-surface truncate">{{ $store->name }}</h3>
                                <p class="font-body text-sm text-on-surface-variant line-clamp-3 mt-1.5 leading-relaxed">
                                    {{ $store->description ?: 'Sin descripción cargada.' }}
                                </p>
                            </div>

                            @if($store->status === 'pending')
                                <div class="bg-surface-container-low border-l-4 border-primary p-3">
                                    <p class="font-body text-xs text-on-surface-variant leading-snug">
                                        <strong class="text-on-surface">En revisión:</strong> Tu tienda será visible al público apenas sea aprobada por un administrador.
                                    </p>
                                </div>
                            @elseif($store->status === 'rejected')
                                <div class="bg-surface-container-low border-l-4 border-primary p-3">
                                    <p class="font-body text-xs text-primary leading-snug">
                                        <strong>Rechazada:</strong> Contacta con soporte para revisar los datos de tu solicitud.
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="border-t border-outline-variant bg-surface-container-low p-4 flex flex-col gap-2">
                            <a href="{{ route('stores.edit', $store) }}" class="flex items-center justify-center w-full px-4 py-2.5 bg-on-surface hover:bg-primary text-surface rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                                Configurar Tienda y Precios
                            </a>
                            <a href="{{ route('stores.public', $store->slug) }}" target="_blank" class="flex items-center justify-center w-full px-4 py-2 font-label text-xs font-semibold text-on-surface hover:text-primary transition-colors">
                                Ver perfil público ↗
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    @if(session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
             class="fixed bottom-8 right-8 bg-secondary text-on-secondary border border-on-secondary-container px-6 py-4 shadow-2xl z-50 font-label text-xs font-semibold uppercase tracking-wider">
            {{ session('message') }}
        </div>
    @endif
</div>
