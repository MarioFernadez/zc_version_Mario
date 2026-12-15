<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Gestión de Planes</h2>
                <p class="text-slate-500">Administra los nombres, precios y límites de los planes de suscripción</p>
            </div>
            <button wire:click="createPlan" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-black hover:bg-indigo-700 transition flex items-center space-x-2 shadow-lg shadow-indigo-100 transform active:scale-95">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                <span>Nuevo Plan</span>
            </button>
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

        <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest">
                            <th class="p-6 text-xs font-black text-slate-400">Nombre</th>
                            <th class="p-6 text-xs font-black text-slate-400">Precio</th>
                            <th class="p-6 text-xs font-black text-slate-400">Límite Prod.</th>
                            <th class="p-6 text-xs font-black text-slate-400">Fotos/Prod.</th>
                            <th class="p-6 text-xs font-black text-slate-400 text-center">Stats</th>
                            <th class="p-6 text-xs font-black text-slate-400 text-center">API Sync</th>
                            <th class="p-6 text-xs font-black text-slate-400 text-center">Estado</th>
                            <th class="p-6 text-xs font-black text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($plans as $plan)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="p-6">
                                    <div class="font-bold text-slate-900">{{ $plan->name }}</div>
                                    <p class="text-xs text-slate-400 italic line-clamp-1 mt-1">{{ $plan->description }}</p>
                                </td>
                                <td class="p-6">
                                    <div class="font-black text-indigo-600">Gs. {{ number_format($plan->price, 0, ',', '.') }}</div>
                                </td>
                                <td class="p-6 text-sm font-bold text-slate-700">
                                    {{ $plan->product_limit > 0 ? $plan->product_limit : 'Ilimitado' }}
                                </td>
                                <td class="p-6 text-sm font-bold text-indigo-500">
                                    {{ $plan->product_image_limit }} fotos
                                </td>
                                <td class="p-6 text-center text-[10px] font-black uppercase">
                                     @if($plan->has_analytics)
                                         <span class="text-indigo-600">Sí</span>
                                     @else
                                         <span class="text-slate-300">-</span>
                                     @endif
                                 </td>
                                <td class="p-6 text-center">
                                    @if($plan->has_api_sync)
                                        <span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase rounded-full">Activo</span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-400 text-[10px] font-black uppercase rounded-full">No</span>
                                    @endif
                                </td>
                                <td class="p-6 text-center">
                                    <span class="px-2 py-1 text-[10px] font-black uppercase rounded-full {{ $plan->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $plan->is_active ? 'Visible' : 'Oculto' }}
                                    </span>
                                </td>
                                <td class="p-6 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button wire:click="editPlan({{ $plan->id }})" class="p-2 text-indigo-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Editar">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </button>
                                        <button onclick="confirm('¿Estás seguro de eliminar este plan?') || event.stopImmediatePropagation()" wire:click="deletePlan({{ $plan->id }})" class="p-2 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Eliminar">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Plan Modal --}}
        @if($showModal)
            <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    <div class="inline-block align-bottom bg-white rounded-[2.5rem] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full animate-in zoom-in-95 duration-200">
                        <div class="p-8 md:p-10">
                            <div class="flex items-center justify-between mb-8">
                                <h3 class="text-2xl font-black text-slate-900 tracking-tight" id="modal-title">
                                    {{ $editingPlanId ? 'Editar Plan' : 'Nuevo Plan' }}
                                </h3>
                                <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600 transition">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>

                            <form wire:submit.prevent="savePlan" class="space-y-6">
                                <div class="grid grid-cols-1 gap-6">
                                    <div>
                                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nombre del Plan</label>
                                        <input type="text" wire:model="name" class="w-full px-5 py-3 bg-slate-50 border-transparent rounded-2xl font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all">
                                        @error('name') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Descripción (Breve)</label>
                                        <textarea wire:model="description" rows="2" class="w-full px-5 py-3 bg-slate-50 border-transparent rounded-2xl font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all"></textarea>
                                    </div>

                                    <div class="grid grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Precio (Gs.)</label>
                                            <input type="number" wire:model="price" class="w-full px-5 py-3 bg-slate-50 border-transparent rounded-2xl font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all">
                                            @error('price') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Límite de Productos</label>
                                            <input type="number" wire:model="product_limit" class="w-full px-5 py-3 bg-slate-50 border-transparent rounded-2xl font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all">
                                            <p class="text-[10px] text-slate-400 font-bold mt-1">Usa 0 para ilimitado</p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Fotos por Producto</label>
                                            <input type="number" wire:model="product_image_limit" min="1" max="10" class="w-full px-5 py-3 bg-slate-50 border-transparent rounded-2xl font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all">
                                            <p class="text-[10px] text-slate-400 font-bold mt-1">Máximo 10 fotos</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-10 py-2">
                                        <label class="flex items-center space-x-3 cursor-pointer group">
                                             <input type="checkbox" wire:model="has_analytics" class="hidden">
                                             <div class="h-6 w-11 rounded-full border-2 transition-all {{ $has_analytics ? 'bg-indigo-600 border-indigo-600' : 'bg-slate-100 border-slate-200' }} relative">
                                                 <div class="absolute h-4 w-4 rounded-full bg-white top-0.5 left-0.5 transition-all {{ $has_analytics ? 'translate-x-5' : '' }}"></div>
                                             </div>
                                             <span class="text-sm font-bold text-slate-700">Métricas/Analytics</span>
                                         </label>

                                        <label class="flex items-center space-x-3 cursor-pointer group">
                                            <input type="checkbox" wire:model="has_api_sync" class="hidden">
                                            <div class="h-6 w-11 rounded-full border-2 transition-all {{ $has_api_sync ? 'bg-indigo-600 border-indigo-600' : 'bg-slate-100 border-slate-200' }} relative">
                                                <div class="absolute h-4 w-4 rounded-full bg-white top-0.5 left-0.5 transition-all {{ $has_api_sync ? 'translate-x-5' : '' }}"></div>
                                            </div>
                                            <span class="text-sm font-bold text-slate-700">Sincronización POS</span>
                                        </label>

                                        <label class="flex items-center space-x-3 cursor-pointer group">
                                            <input type="checkbox" wire:model="is_active" class="hidden">
                                            <div class="h-6 w-11 rounded-full border-2 transition-all {{ $is_active ? 'bg-emerald-500 border-emerald-500' : 'bg-slate-100 border-slate-200' }} relative">
                                                <div class="absolute h-4 w-4 rounded-full bg-white top-0.5 left-0.5 transition-all {{ $is_active ? 'translate-x-5' : '' }}"></div>
                                            </div>
                                            <span class="text-sm font-bold text-slate-700">Activo / Visible</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="mt-8 flex gap-3 pt-6 border-t border-slate-100">
                                    <button type="button" wire:click="closeModal" class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition">Cancelar</button>
                                    <button type="submit" class="flex-[2] bg-indigo-600 text-white px-6 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition transform active:scale-95">
                                        {{ $editingPlanId ? 'Actualizar Plan' : 'Guardar Nuevo Plan' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
