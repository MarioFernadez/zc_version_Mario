<div x-data="{ open: false }" class="relative ml-4">
    @if($stores->count() > 1)
        <div class="flex items-center space-x-2">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest hidden md:block">Tienda Activa:</span>
            <button @click="open = !open" type="button" class="inline-flex items-center px-4 py-2 border border-slate-200 text-sm leading-4 font-bold rounded-2xl text-slate-700 bg-white hover:border-indigo-500 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-300 shadow-sm group">
                @php
                    $activeStore = $stores->firstWhere('id', $currentStoreId);
                    if (!$activeStore && $currentStoreId) {
                        $activeStore = \App\Models\Store::find($currentStoreId);
                    }
                    if (!$activeStore) {
                        $activeStore = $stores->first();
                    }
                @endphp
                
                @if($activeStore)
                    <div class="h-5 w-5 bg-indigo-50 rounded-lg flex items-center justify-center mr-2 shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                        @if($activeStore->logo)
                            <img src="{{ asset('storage/' . $activeStore->logo) }}" alt="{{ $activeStore->name }}" class="h-full w-full object-contain p-0.5 rounded-lg">
                        @else
                            <span class="text-[10px] font-black">{{ substr($activeStore->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <span class="truncate max-w-[120px]">{{ $activeStore->name }}</span>
                @else
                    <span>Seleccionar Tienda</span>
                @endif
                
                <svg class="ml-2 -mr-0.5 h-4 w-4 transition-transform duration-300" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>

        <div x-show="open" 
             @click.away="open = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-1"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-1"
             class="absolute right-0 z-50 mt-2 w-64 origin-top-right rounded-[1.5rem] bg-white shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden border border-slate-100" 
             style="display: none;">
            
            <div class="p-4 border-b border-slate-50 bg-slate-50/50">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tus Tiendas Registradas</p>
            </div>

            <div class="py-1 max-h-60 overflow-y-auto custom-scrollbar">
                @foreach($stores as $store)
                    <button wire:click="selectStore({{ $store->id }})" 
                            class="flex w-full items-center px-4 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:text-indigo-600 transition group {{ $store->id == $currentStoreId ? 'bg-indigo-50/50 text-indigo-600 border-l-4 border-indigo-600 pl-3' : '' }}">
                        <div class="h-8 w-8 bg-slate-100 rounded-xl flex items-center justify-center mr-3 shrink-0 border border-slate-200 object-contain overflow-hidden group-hover:border-indigo-300">
                            @if($store->logo)
                                <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" class="h-full w-full object-contain p-1">
                            @else
                                <span class="text-xs font-black text-slate-300">{{ substr($store->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="flex flex-col items-start truncate">
                            <span class="truncate">{{ $store->name }}</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tight">{{ $store->plan->name }}</span>
                        </div>
                        
                        @if($store->id == $currentStoreId)
                            <svg class="ml-auto h-4 w-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        @endif
                    </button>
                @endforeach
            </div>

            <a href="{{ route('stores.create') }}" class="block px-4 py-3 text-center border-t border-slate-50 text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:bg-indigo-50 transition">
                + Crear nueva tienda
            </a>
        </div>
    @else
        <!-- Only one store or none, just show the name if exists -->
        @php $store = $stores->first(); @endphp
        @if($store)
            <div class="hidden md:flex items-center px-4 py-2 text-sm font-bold text-slate-400 space-x-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                <span class="truncate max-w-[150px] italic">{{ $store->name }}</span>
            </div>
        @endif
    @endif

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</div>
