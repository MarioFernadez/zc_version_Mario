<div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden h-full flex flex-col">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <div>
            <h4 class="font-black text-slate-900 tracking-tight flex items-center italic">
                <svg class="h-5 w-5 mr-2 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                Moderación de "Destacados"
            </h4>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Elige qué tiendas salen primero en la Home</p>
        </div>
        <div class="relative w-40">
            <input wire:model.live="search" type="text" placeholder="Buscar..." class="w-full pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
            <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
        </div>
    </div>

    @if(session()->has('message'))
        <div class="px-6 py-2 bg-indigo-50 text-[10px] font-black text-indigo-600 uppercase tracking-widest text-center">
            {{ session('message') }}
        </div>
    @endif

    <div class="flex-1 overflow-y-auto max-h-[400px] divide-y divide-slate-100 custom-scrollbar">
        @forelse($stores as $store)
            <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition duration-300">
                <div class="flex items-center space-x-3 truncate">
                    <div class="h-10 w-10 bg-slate-100 rounded-lg flex items-center justify-center overflow-hidden border border-slate-200 shrink-0">
                        @if($store->logo)
                            <img src="{{ asset('storage/' . $store->logo) }}" class="h-full w-full object-contain p-1">
                        @else
                            <span class="text-xs font-black text-slate-300">{{ substr($store->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="truncate">
                        <h5 class="text-xs font-black text-slate-700 truncate tracking-tight">{{ $store->name }}</h5>
                        <p class="text-[9px] font-bold text-slate-400">{{ $store->plan ? $store->plan->name : 'Plan Gratuito' }}</p>
                    </div>
                </div>

                <button wire:click="toggleFeatured({{ $store->id }})" 
                        class="p-2 transition-all duration-500 {{ $store->is_featured ? 'text-amber-500 bg-amber-50 shadow-sm shadow-amber-100/50' : 'text-slate-300 hover:text-slate-400 grayscale' }} rounded-xl">
                    <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                </button>
            </div>
        @empty
            <div class="p-10 text-center">
                <p class="text-xs font-bold text-slate-400 uppercase italic tracking-widest">No se encontraron tiendas aprobadas</p>
            </div>
        @endforelse
    </div>

    <div class="p-4 bg-slate-50 border-t border-slate-100">
        <div class="flex items-center justify-between text-[10px] font-black text-slate-400 uppercase tracking-widest">
            <span>Tiendas Destacadas:</span>
            <span class="text-amber-600 bg-amber-50 px-2 py-0.5 rounded-md">{{ $stores->where('is_featured', true)->count() }}</span>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</div>
