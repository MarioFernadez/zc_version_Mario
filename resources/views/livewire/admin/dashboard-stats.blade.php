<div>
    @if(auth()->user()->role === 'admin')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- New Stores Pending -->
        <a href="{{ route('admin.stores') }}" class="group relative bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:border-amber-400 hover:shadow-xl hover:shadow-amber-100/50 transition-all duration-300">
            @if($pendingStoresCount > 0)
                <span class="absolute -top-2 -right-2 flex h-6 w-6">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-6 w-6 bg-amber-500 text-white text-[10px] items-center justify-center font-black">{{ $pendingStoresCount }}</span>
                </span>
            @endif
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-amber-50 rounded-2xl text-amber-600 group-hover:scale-110 transition duration-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tiendas Pendientes</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $pendingStoresCount }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs font-bold text-amber-600">
                <span>Revisar solicitudes</span>
                <svg class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
            </div>
        </a>

        <!-- Subscription Requests Pending -->
        <a href="{{ route('admin.subscriptions') }}" class="group relative bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:border-indigo-400 hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-300">
            @if($pendingSubsCount > 0)
                <span class="absolute -top-2 -right-2 flex h-6 w-6">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-6 w-6 bg-indigo-500 text-white text-[10px] items-center justify-center font-black">{{ $pendingSubsCount }}</span>
                </span>
            @endif
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-indigo-50 rounded-2xl text-indigo-600 group-hover:scale-110 transition duration-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pagos por Verificar</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $pendingSubsCount }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs font-bold text-indigo-600">
                <span>Validar comprobantes</span>
                <svg class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
            </div>
        </a>

        <!-- Total Active Stores -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 transition-all duration-300">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-emerald-50 rounded-2xl text-emerald-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tiendas Activas</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $activeStoresCount }}</h3>
                </div>
            </div>
            <div class="mt-4 text-[10px] font-bold text-slate-400 uppercase">En vivo en el marketplace</div>
        </div>

        <!-- Total Registered Users -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 transition-all duration-300">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-purple-50 rounded-2xl text-purple-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Usuarios Totales</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalUsersCount }}</h3>
                </div>
            </div>
            <div class="mt-4 text-[10px] font-bold text-slate-400 uppercase">Comunidad de dueños</div>
        </div>

        <!-- Monthly Revenue (Pillar 2) -->
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 p-6 rounded-[2.5rem] shadow-xl shadow-indigo-100 relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-[10px] font-black text-indigo-100 uppercase tracking-widest opacity-80">Ingresos del Mes</p>
                <h3 class="text-2xl font-black text-white mt-1">Gs. {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
                <div class="mt-4 flex items-center text-[10px] font-bold text-indigo-100">
                    <span class="bg-white/20 px-2 py-1 rounded-lg">Corte: {{ now()->translatedFormat('F Y') }}</span>
                </div>
            </div>
            <svg class="absolute -right-4 -bottom-4 h-24 w-24 text-white/10 group-hover:scale-110 transition duration-700" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" /><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" /></svg>
        </div>

        <!-- Total Earnings (Pillar 2) -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 relative overflow-hidden group">
            <div class="relative z-10 flex items-center space-x-4">
                <div class="p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition duration-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Recaudación Total</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5">Gs. {{ number_format($totalEarnings, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="mt-4 text-[10px] font-bold text-emerald-600 uppercase tracking-tight">Histórico acumulado</div>
            <svg class="absolute -right-6 -bottom-6 h-20 w-20 text-emerald-50 opacity-50" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
        </div>
    </div>
    @endif
</div>
