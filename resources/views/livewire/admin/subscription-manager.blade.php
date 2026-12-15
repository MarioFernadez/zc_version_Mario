<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-black text-slate-900">Solicitudes de Suscripción</h2>
                <p class="text-slate-500">Valida los pagos y activa los nuevos planes para las tiendas</p>
            </div>
            <div class="flex space-x-3">
                <select wire:model.live="statusFilter" class="rounded-xl border-slate-200 text-sm font-black text-slate-700 focus:ring-indigo-500 min-w-[150px]">
                    <option value="">Todas las Solicitudes</option>
                    <option value="pending">Solo Pendientes ⏳</option>
                    <option value="approved">Solo Aprobadas ✅</option>
                    <option value="rejected">Solo Rechazadas ❌</option>
                </select>
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl font-bold text-sm">
                {{ session('message') }}
            </div>
        @endif

        @if(session()->has('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl font-bold text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-wider">Tienda / Dueño</th>
                            <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-wider">Plan Solicitado</th>
                            <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-wider">Pago / Comprobante</th>
                            <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-wider">Estado</th>
                            <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($requests as $request)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-6">
                                    <div class="font-bold text-slate-900">{{ $request->store->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $request->store->owner->email }}</div>
                                </td>
                                <td class="p-6">
                                    <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-indigo-100 text-indigo-700 uppercase tracking-widest">
                                        {{ $request->plan->name }}
                                    </div>
                                    <div class="text-xs font-black text-slate-900 mt-2 tracking-tight">GS. {{ number_format($request->amount ?: $request->plan->price, 0, ',', '.') }}</div>
                                    <div class="text-[9px] font-bold text-slate-400 uppercase mt-1">{{ $request->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="p-6">
                                    <div class="text-sm font-medium text-slate-700">{{ $request->billingMethod->name }}</div>
                                    @if($request->proof_path)
                                        <a href="{{ route('subscription-requests.proof', $request->id) }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 text-xs font-bold hover:underline flex items-center mt-1">
                                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            Ver Comprobante
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-xs">Sin comprobante</span>
                                    @endif
                                </td>
                                <td class="p-6">
                                    <span class="px-2 py-1 text-[10px] font-black uppercase rounded-full 
                                        {{ $request->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                        {{ $request->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                        {{ $request->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                        {{ $request->status }}
                                    </span>
                                </td>
                                <td class="p-6">
                                    @if($request->status === 'pending')
                                        <div class="flex space-x-2">
                                            <button type="button"
                                                    wire:click="approveRequest({{ $request->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="approveRequest({{ $request->id }}),rejectRequest"
                                                    class="p-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                                                    title="Aprobar">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                            </button>
                                            <button type="button"
                                                    wire:loading.attr="disabled"
                                                    wire:target="approveRequest,rejectRequest"
                                                    onclick="const notes = prompt('Motivo del rechazo:'); if(notes) @this.rejectRequest({{ $request->id }}, notes)"
                                                    class="p-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                                                    title="Rechazar">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-xs">Procesado</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-20 text-center text-slate-400 italic">No hay solicitudes en este momento.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($requests->hasPages())
                <div class="p-6 border-t border-slate-100">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
