<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Medios de Pago</h2>
                <p class="text-slate-500">Configura las cuentas y formas de pago para las suscripciones</p>
            </div>
            <button wire:click="createMethod" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-black hover:bg-indigo-700 transition flex items-center space-x-2 shadow-lg shadow-indigo-100 transform active:scale-95">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                <span>Nuevo Método</span>
            </button>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl font-bold text-sm">
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 uppercase tracking-widest text-[10px] font-black text-slate-400">
                            <th class="p-6">Método de Pago</th>
                            <th class="p-6">Instrucciones / Datos</th>
                            <th class="p-6 text-center">Estado</th>
                            <th class="p-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($methods as $method)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="p-6 align-top">
                                    <div class="font-bold text-slate-900">{{ $method->name }}</div>
                                </td>
                                <td class="p-6 align-top max-w-md">
                                    <div class="text-sm text-slate-600 font-medium whitespace-pre-line">{{ $method->instructions }}</div>
                                </td>
                                <td class="p-6 text-center align-top">
                                    <span class="px-3 py-1 text-[10px] font-black uppercase rounded-full {{ $method->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $method->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="p-6 text-right align-top">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button wire:click="editMethod({{ $method->id }})" class="p-2 text-indigo-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Editar">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </button>
                                        <button onclick="confirm('¿Estás seguro de eliminar este método?') || event.stopImmediatePropagation()" wire:click="deleteMethod({{ $method->id }})" class="p-2 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Eliminar">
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

        {{-- Modal --}}
        @if($showModal)
            <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    <div class="inline-block align-bottom bg-white rounded-[2.5rem] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full animate-in zoom-in-95 duration-200">
                        <div class="p-8 md:p-10">
                            <div class="flex items-center justify-between mb-8">
                                <h3 class="text-2xl font-black text-slate-900 tracking-tight" id="modal-title">
                                    {{ $editingMethodId ? 'Editar Medio de Pago' : 'Nuevo Medio de Pago' }}
                                </h3>
                                <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600 transition">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>

                            <form wire:submit.prevent="saveMethod" class="space-y-6">
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nombre (Ej: Transferencia Bancaria)</label>
                                    <input type="text" wire:model="name" class="w-full px-5 py-3 bg-slate-50 border-transparent rounded-2xl font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all">
                                    @error('name') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Instrucciones que verá el dueño de la tienda</label>
                                    <textarea wire:model="instructions" rows="5" placeholder="Escribe aquí el número de cuenta, RUC, nombre del banco, o cualquier otra instrucción necesaria..." class="w-full px-5 py-3 bg-slate-50 border-transparent rounded-2xl font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all"></textarea>
                                    @error('instructions') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="flex items-center space-x-3 cursor-pointer group w-fit">
                                        <input type="checkbox" wire:model="is_active" class="hidden">
                                        <div class="h-6 w-11 rounded-full border-2 transition-all {{ $is_active ? 'bg-emerald-500 border-emerald-500' : 'bg-slate-100 border-slate-200' }} relative">
                                            <div class="absolute h-4 w-4 rounded-full bg-white top-0.5 left-0.5 transition-all {{ $is_active ? 'translate-x-5' : '' }}"></div>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700 text-indigo-500">Activo (Visible para clientes)</span>
                                    </label>
                                </div>

                                <div class="mt-8 flex gap-3 pt-6 border-t border-slate-100">
                                    <button type="button" wire:click="closeModal" class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition">Cancelar</button>
                                    <button type="submit" class="flex-[2] bg-indigo-600 text-white px-6 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition transform active:scale-95">
                                        {{ $editingMethodId ? 'Actualizar Método' : 'Guardar Nuevo Método' }}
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
