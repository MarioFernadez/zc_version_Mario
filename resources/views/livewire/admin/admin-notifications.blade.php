<div class="relative ml-2" x-data="{ open: false }" @click.away="open = false">
    <button @click="open = !open" class="relative p-2 text-slate-400 hover:text-indigo-600 transition-colors duration-300 focus:outline-none group">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        
        @if($totalPending > 0)
            <span class="absolute top-1 right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-[9px] text-white font-black items-center justify-center">
                    {{ $totalPending }}
                </span>
            </span>
        @endif
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden"
         style="display: none;">
        
        <div class="p-4 border-b border-slate-50 bg-slate-50/50">
            <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest italic">Pendientes de Revisión</h4>
        </div>

        <div class="divide-y divide-slate-50">
            @if($pendingStores > 0)
                <a href="{{ route('admin.stores') }}" class="flex items-center p-4 hover:bg-slate-50 transition group">
                    <div class="h-8 w-8 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center mr-3 shrink-0 group-hover:bg-amber-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-700">Tiendas</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $pendingStores }} registros nuevos</p>
                    </div>
                </a>
            @endif

            @if($pendingSubs > 0)
                <a href="{{ route('admin.subscriptions') }}" class="flex items-center p-4 hover:bg-slate-50 transition group">
                    <div class="h-8 w-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center mr-3 shrink-0 group-hover:bg-indigo-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-700">Suscripciones</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $pendingSubs }} pagos por validar</p>
                    </div>
                </a>
            @endif

            @if($totalPending === 0)
                <div class="p-8 text-center">
                    <svg class="h-10 w-10 text-slate-200 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    <p class="text-[10px] font-bold text-slate-400 uppercase italic">Todo al día</p>
                </div>
            @endif
        </div>

        @if($totalPending > 0)
            <div class="p-3 bg-slate-50 text-center">
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Tienes trabajo pendiente</span>
            </div>
        @endif
    </div>
</div>
