<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase">Total</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="text-indigo-500 opacity-20">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase">Pendientes</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['pending'] }}</h3>
                    </div>
                    <div class="text-amber-500 opacity-20">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase">Aprobadas</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['approved'] }}</h3>
                    </div>
                    <div class="text-emerald-500 opacity-20">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase">Rechazadas</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['rejected'] }}</h3>
                    </div>
                    <div class="text-red-500 opacity-20">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Store List -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
            <div class="p-8 border-b border-slate-100 bg-white sticky top-0 z-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 flex items-center">
                            <svg class="h-7 w-7 mr-3 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            Todas las Tiendas
                        </h2>
                        <p class="text-slate-500 mt-1">Revisa y gestiona el estado de las tiendas registradas</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <input wire:model.live="search" type="text" placeholder="Buscar por nombre, dueño o email..." class="rounded-xl border-slate-200 text-sm focus:ring-indigo-500 w-64">
                        <select wire:model.live="statusFilter" class="rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
                            <option value="">Todos los estados</option>
                            <option value="pending">Pendientes</option>
                            <option value="approved">Aprobadas</option>
                            <option value="rejected">Rechazadas</option>
                        </select>
                        <select wire:model.live="demoFilter" class="rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
                            <option value="">Todas (Reales + Muestra)</option>
                            <option value="real">Solo Reales</option>
                            <option value="demo">Solo Muestra ({{ $stats['demo'] }})</option>
                        </select>
                        @if($stats['demo'] > 0)
                            <button wire:click="clearDemoStores" onclick="confirm('¿Eliminar las {{ $stats['demo'] }} tiendas de muestra y sus productos? Las tiendas reales NO serán afectadas.') || event.stopImmediatePropagation()" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-black transition shadow-sm">
                                Borrar Muestra ({{ $stats['demo'] }})
                            </button>
                        @else
                            <button wire:click="seedDemoStores" onclick="confirm('¿Cargar los 100 negocios de muestra de Encarnación?') || event.stopImmediatePropagation()" class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white rounded-xl text-xs font-black transition shadow-sm">
                                Cargar Muestra (100)
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-8 overflow-x-auto">
                @if(session()->has('message'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl font-bold text-sm">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="space-y-4">
                    @forelse($stores as $store)
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-6 bg-slate-50 rounded-2xl border border-slate-200 group hover:border-indigo-300 transition-all duration-300">
                            <div class="flex items-center space-x-5">
                                <div class="h-16 w-16 bg-white rounded-xl flex items-center justify-center overflow-hidden border border-slate-200 shrink-0">
                                    @if($store->logo)
                                        <img src="{{ asset('storage/' . $store->logo) }}" class="h-full w-full object-contain p-2">
                                    @else
                                        <span class="text-2xl font-black text-slate-200">{{ substr($store->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <h3 class="text-lg font-bold text-slate-900">{{ $store->name }}</h3>
                                        @if($store->status === 'approved')
                                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] uppercase font-black rounded-full border border-emerald-200">✓ Aprobada</span>
                                        @elseif($store->status === 'rejected')
                                            <span class="px-2 py-0.5 bg-red-100 text-red-700 text-[10px] uppercase font-black rounded-full border border-red-200">× Rechazada</span>
                                        @else
                                            <span class="px-2 py-0.5 bg-amber-100 text-amber-700 text-[10px] uppercase font-black rounded-full border border-amber-200">⌛ Pendiente</span>
                                        @endif

                                        @if($store->is_demo)
                                            <span class="px-2 py-0.5 bg-violet-100 text-violet-700 text-[10px] uppercase font-black rounded-full border border-violet-200">Muestra</span>
                                        @endif
                                        @if($store->is_featured)
                                            <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] uppercase font-black rounded-full border border-indigo-200">★ Destacada</span>
                                        @endif
                                        @if($store->is_suspended)
                                            <span class="px-2 py-0.5 bg-slate-900 text-white text-[10px] uppercase font-black rounded-full border border-slate-700">🚫 Suspendida</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center mt-1 space-x-2">
                                        <div class="flex items-center bg-white px-2 py-0.5 rounded-lg border border-slate-100 shadow-sm">
                                            <div class="h-4 w-4 bg-indigo-50 text-indigo-500 rounded-md flex items-center justify-center mr-1.5">
                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                            </div>
                                            <span class="text-[10px] font-black text-slate-700 uppercase tracking-tight">{{ $store->owner->name }}</span>
                                            <span class="mx-1.5 text-slate-300">•</span>
                                            <span class="text-[10px] font-bold text-slate-400 lowercase">{{ $store->owner->email }}</span>
                                        </div>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-wider space-x-2 flex items-center">
                                        <span>Slug: <span class="text-slate-500 lowercase">{{ $store->slug }}</span></span>
                                        <span class="text-slate-200">|</span>
                                        <span class="{{ $store->subscription_expires_at && $store->subscription_expires_at->isPast() ? 'text-red-500' : 'text-slate-400' }}">
                                            Vence: <span class="text-slate-500">{{ $store->subscription_expires_at ? $store->subscription_expires_at->format('d/m/Y') : 'Permanente' }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 mt-4 md:mt-0">
                                <button wire:click="toggleSuspension({{ $store->id }})" class="px-3 py-1.5 {{ $store->is_suspended ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-900 text-white' }} rounded-lg text-xs font-bold transition shadow-sm">
                                    {{ $store->is_suspended ? 'Reactivar' : 'Suspender' }}
                                </button>

                                @if($store->status !== 'approved')
                                    <button wire:click="approveStore({{ $store->id }})" class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-xs font-bold transition shadow-sm">Aprobar</button>
                                @endif
                                
                                @if($store->status !== 'rejected')
                                    <button wire:click="rejectStore({{ $store->id }})" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold transition shadow-sm">Rechazar</button>
                                @endif

                                <button wire:click="toggleFeatured({{ $store->id }})" class="{{ $store->is_featured ? 'bg-amber-100 text-amber-600 border-amber-200' : 'bg-white text-slate-600 border-slate-200' }} border px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                    {{ $store->is_featured ? 'Quitar Destacado' : 'Destacar' }}
                                </button>
                                
                                <a href="{{ route('stores.edit', $store->id) }}" class="px-3 py-1.5 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-xs font-bold transition">Editar</a>
                                
                                <button wire:click="deleteStore({{ $store->id }})" onclick="confirm('¿Estás seguro?') || event.stopImmediatePropagation()" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-xs font-bold transition border border-red-100">Eliminar</button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-20 grayscale opacity-40">
                            <svg class="h-20 w-20 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <p class="text-lg font-bold">No se encontraron tiendas</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $stores->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
