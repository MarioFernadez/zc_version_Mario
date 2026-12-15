<div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <div>
            <h4 class="font-black text-slate-900 tracking-tight flex items-center italic">
                <svg class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Auditoría de Actividad
            </h4>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Historial reciente de la plataforma</p>
        </div>
        <button wire:click="$refresh" class="p-2 text-slate-400 hover:text-indigo-600 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
        </button>
    </div>

    <div class="divide-y divide-slate-100">
        @forelse($logs as $log)
            <div class="p-4 hover:bg-slate-50 transition duration-300">
                <div class="flex items-start justify-between">
                    <div class="flex-1 space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-md 
                                {{ $log->action_type === 'success' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                {{ $log->action_type === 'warning' ? 'bg-amber-50 text-amber-600' : '' }}
                                {{ $log->action_type === 'error' ? 'bg-red-50 text-red-600' : '' }}
                                {{ $log->action_type === 'info' ? 'bg-indigo-50 text-indigo-600' : '' }}
                            ">
                                {{ $log->action_type }}
                            </span>
                            <span class="text-[10px] font-bold text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs font-bold text-slate-700 leading-tight">{{ $log->description }}</p>
                        @if($log->user)
                            <div class="flex items-center space-x-1">
                                <span class="text-[9px] font-bold text-slate-400">Por:</span>
                                <span class="text-[9px] font-black text-indigo-500 uppercase">{{ $log->user->name }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-10 text-center">
                <p class="text-xs font-bold text-slate-400 uppercase italic">Sin actividad registrada recientemente</p>
            </div>
        @endforelse
    </div>

    <div class="p-4 bg-slate-50 border-t border-slate-100">
        {{ $logs->links() }}
    </div>
</div>
