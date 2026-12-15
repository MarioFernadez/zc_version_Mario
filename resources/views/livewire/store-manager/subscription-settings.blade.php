<div class="py-12 bg-surface-container-low min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h2 class="text-3xl font-black text-slate-900">Mi Plan y Suscripción</h2>
            <p class="text-slate-500">Gestiona los límites y capacidades de tu tienda</p>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-none font-bold text-sm">
                {{ session('message') }}
            </div>
        @endif

        <!-- Current Plan Info -->
        <div class="bg-white rounded-none shadow-xl p-8 mb-8 border border-outline-variant">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="text-xs font-black uppercase tracking-widest text-primary">Plan Actual</span>
                    <h3 class="text-4xl font-black text-slate-900 mt-1">{{ $this->store->plan->name ?? 'Plan Gratuito' }}</h3>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-slate-400 uppercase">Estado de la cuenta</p>
                    <p class="font-black text-xl {{ $this->store->is_suspended ? 'text-red-500' : 'text-secondary' }}">
                        {{ $this->store->is_suspended ? 'Suspendida' : 'Activa' }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mt-1">
                        {{ $this->store->subscription_expires_at ? 'Vence: ' . $this->store->subscription_expires_at->format('d/m/Y') : 'Vigencia: Permanente' }}
                    </p>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-outline-variant">
                <div class="flex justify-between items-end mb-2">
                    <p class="text-sm font-bold text-slate-600 uppercase">Uso de Productos</p>
                    <p class="text-sm font-bold text-slate-900">
                        @php
                            $limit = $this->store->plan ? $this->store->plan->product_limit : 30;
                            $percent = $limit > 0 ? min(100, ($productCount / $limit) * 100) : 0;
                        @endphp
                        {{ $productCount }} / {{ $limit > 0 ? $limit : '∞' }}
                    </p>
                </div>
                <div class="h-4 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-primary transition-all duration-500" style="width: {{ $percent }}%"></div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    {{ $this->store->plan ? $this->store->plan->description : 'Plan básico para comenzar tu tienda con hasta 30 productos y gestión manual.' }}
                </p>
            </div>
        </div>

        @if($pendingRequest)
            <div class="bg-amber-50 border border-amber-200 rounded-none p-6 mb-8 flex items-center">
                <div class="h-12 w-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <h4 class="font-black text-amber-800">Solicitud de mejora en proceso</h4>
                    <p class="text-amber-700 text-sm">Estamos revisando tu pago para el plan <span class="font-bold">{{ $pendingRequest->plan->name }}</span>. Recibirás una notificación cuando se active.</p>
                </div>
            </div>
        @elseif(!$isSubmitting)
            <h4 class="text-xl font-black text-slate-900 mb-6">Mejora tu presencia</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($plans as $plan)
                    @if($plan->id !== $this->store->plan_id)
                        <div class="bg-white rounded-none shadow-lg border border-outline-variant p-8 flex flex-col hover:border-indigo-300 transition-all group">
                            <h5 class="text-2xl font-black text-slate-900">{{ $plan->name }}</h5>
                            <p class="text-primary font-black text-3xl my-4">GS. {{ number_format($plan->price, 0, ',', '.') }}<span class="text-xs text-slate-400 font-bold uppercase">/ pago</span></p>
                            <p class="text-slate-500 text-sm mb-6 flex-grow">{{ $plan->description }}</p>
                            
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center text-sm font-bold text-slate-700">
                                    <svg class="h-5 w-5 text-secondary mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                    Límite: {{ $plan->product_limit ?: 'Ilimitado' }} productos
                                </li>
                                @if($plan->has_api_sync)
                                    <li class="flex items-center text-sm font-bold text-slate-700">
                                        <svg class="h-5 w-5 text-secondary mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                        Sincronización POS Automática
                                    </li>
                                @endif
                            </ul>

                            <button wire:click="startUpgrade({{ $plan->id }})" class="w-full py-4 bg-slate-900 text-white rounded-none font-black hover:bg-slate-800 transition transform hover:-translate-y-1">
                                Seleccionar Plan
                            </button>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <!-- Formulario de Pago -->
            <div class="bg-white rounded-none shadow-2xl p-8 border border-outline-variant">
                <button wire:click="$set('isSubmitting', false)" class="text-slate-400 hover:text-slate-600 text-sm font-bold mb-6 flex items-center">
                    ← Volver a los planes
                </button>
                <h4 class="text-2xl font-black text-slate-900 mb-6 underline decoration-indigo-500 underline-offset-8">Instrucciones de Pago</h4>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase mb-2">1. Selecciona el Medio de Pago</label>
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($billingMethods as $method)
                                <label class="relative flex items-center p-4 rounded-none border cursor-pointer hover:bg-surface-container-low transition {{ $selectedBillingMethodId == $method->id ? 'border-primary bg-surface-container-low' : 'border-outline-variant' }}">
                                    <input type="radio" wire:model.live="selectedBillingMethodId" value="{{ $method->id }}" class="sr-only">
                                    <div class="h-10 w-10 rounded-xl bg-white border border-outline-variant flex items-center justify-center mr-4">
                                        <svg class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                                    </div>
                                    <div class="flex-grow">
                                        <p class="font-black text-slate-900">{{ $method->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $method->instructions }}</p>
                                    </div>
                                    @if($selectedBillingMethodId == $method->id)
                                        <svg class="h-6 w-6 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                        @error('selectedBillingMethodId') <span class="text-red-500 text-xs font-bold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase mb-2">2. Sube tu comprobante (Foto/Captura)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-none hover:border-indigo-400 transition cursor-pointer relative">
                            <input type="file" wire:model="proof" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <div class="space-y-1 text-center font-bold">
                                @if($proof)
                                    <svg class="mx-auto h-12 w-12 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <p class="text-xs text-secondary">Archivo listo: {{ $proof->getClientOriginalName() }}</p>
                                @else
                                    <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 005.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-slate-600">
                                        <span>Cargar un archivo</span>
                                    </div>
                                    <p class="text-xs text-slate-400">PNG, JPG hasta 2MB</p>
                                @endif
                            </div>
                        </div>
                        @error('proof') <span class="text-red-500 text-xs font-bold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <button wire:click="submitRequest" wire:loading.attr="disabled" class="w-full py-4 bg-primary text-white rounded-none font-black hover:bg-primary-container transition transform hover:-translate-y-1 disabled:opacity-50">
                        <span wire:loading.remove>Enviar Solicitud de Mejora</span>
                        <span wire:loading>Procesando...</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Payment History -->
        <div class="bg-white rounded-none shadow-xl overflow-hidden mb-8 border border-outline-variant">
            <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                <div>
                    <h4 class="text-xl font-black text-slate-900">Historial de Pagos</h4>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Registros de suscripción y renovaciones</p>
                </div>
                <div class="h-10 w-10 bg-surface-container-low text-primary rounded-xl flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Fecha</th>
                            <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Plan</th>
                            <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Monto</th>
                            <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Método</th>
                            <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Estado</th>
                            <th class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Comprobante</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($history as $item)
                            <tr class="hover:bg-surface-container-low/50 transition duration-300">
                                <td class="px-8 py-5">
                                    <p class="text-sm font-bold text-slate-800">{{ $item->created_at->format('d/m/Y') }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $item->created_at->format('H:i') }} hs</p>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-xs font-black text-slate-700 uppercase">{{ $item->plan->name }}</span>
                                </td>
                                <td class="px-8 py-5 text-sm font-black text-slate-900">
                                    GS. {{ number_format($item->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-8 py-5 text-xs font-bold text-slate-600">
                                    {{ $item->billingMethod->name }}
                                </td>
                                <td class="px-8 py-5 text-center">
                                    @if($item->status === 'approved')
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black bg-emerald-100 text-emerald-700 uppercase tracking-widest">Aprobado</span>
                                    @elseif($item->status === 'rejected')
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black bg-red-100 text-red-700 uppercase tracking-widest">Rechazado</span>
                                        @if($item->admin_notes)
                                            <p class="mt-1 text-[9px] text-red-400 font-bold max-w-[150px] mx-auto leading-tight">{{ $item->admin_notes }}</p>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black bg-amber-100 text-amber-700 uppercase tracking-widest">Pendiente</span>
                                    @endif
                                </td>
                                <td class="px-8 py-5 text-right">
                                    @if($item->proof_path)
                                        <a href="{{ route('subscription-requests.proof', $item->id) }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-indigo-700 font-black text-xs flex items-center justify-end group">
                                            <svg class="h-4 w-4 mr-1 group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            Ver Ticket
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-8 py-12 text-center">
                                    <div class="flex flex-col items-center opacity-30">
                                        <svg class="h-10 w-10 text-slate-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                        <p class="text-sm font-black text-slate-900 uppercase tracking-widest">No hay pagos registrados</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
