<div class="p-6">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-2xl font-black text-slate-900 mb-8">Administrar Banners Laterales (Vertical 265x600 y Cuadrados 265x265)</h2>

        @if (session()->has('message'))
            <div class="mb-4 p-4 bg-emerald-50 text-emerald-700 rounded-2xl border border-emerald-100 font-bold animate-fade-in">
                {{ session('message') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form -->
            <div class="lg:col-span-1">
                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h3 class="text-lg font-black text-slate-800 mb-6">{{ $editingBannerId ? 'Editar Banner' : 'Nuevo Banner' }}</h3>
                    
                    <form wire:submit.prevent="save" class="space-y-6">
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Formato del Espacio</label>
                            <select wire:model.live="type" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500">
                                <option value="square">Cuadrado - Comercios (265x265)</option>
                                <option value="vertical">Vertical - Principal (265x600)</option>
                            </select>
                            @error('type') <span class="text-xs text-red-500 font-bold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Imagen (Recomendado {{ $type === 'square' ? '265x265 o 600x600' : '265x600' }})</label>
                            <input type="file" wire:model="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition">
                            @error('image') <span class="text-xs text-red-500 font-bold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Título / Mensaje (opcional en cuadrados)</label>
                            <input type="text" wire:model="title" placeholder="{{ $type === 'square' ? 'Ej: Publique aquí (dejar vacío para mostrar solo la imagen)' : 'Ej: Ofertas de la Semana' }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500">
                            @error('title') <span class="text-xs text-red-500 font-bold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Link (URL)</label>
                                <input type="text" wire:model="link" placeholder="https://..." class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500">
                                @error('link') <span class="text-xs text-red-500 font-bold mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Orden</label>
                                <input type="number" min="0" wire:model="order_index" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>

                        <div class="flex space-x-3 pt-4">
                            <button type="submit" class="flex-1 bg-indigo-600 whitespace-nowrap text-white px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                                {{ $editingBannerId ? 'Actualizar' : 'Crear Banner' }}
                            </button>
                            @if($editingBannerId)
                                <button type="button" wire:click="cancelEdit" class="px-6 py-4 bg-slate-100 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-200 transition">
                                    X
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- List -->
            <div class="lg:col-span-2">
                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h3 class="text-lg font-black text-slate-800 mb-6 font-medium text-sm">Banners Existentes</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($banners as $banner)
                            <div class="relative group rounded-3xl overflow-hidden border border-slate-100 shadow-sm">
                                <img src="{{ asset('storage/' . $banner->image_path) }}" class="w-full h-48 object-cover">
                                <div class="p-4 bg-white flex items-center justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ ($banner->type ?? 'vertical') === 'square' ? 'bg-indigo-50 text-indigo-600' : 'bg-amber-50 text-amber-700' }}">
                                                {{ ($banner->type ?? 'vertical') === 'square' ? 'Cuadrado 265x265' : 'Vertical 265x600' }}
                                            </span>
                                            @if(($banner->type ?? 'vertical') === 'square')
                                                <span class="text-[10px] font-bold text-slate-400">#{{ $banner->order_index }}</span>
                                            @endif
                                        </div>
                                        <p class="text-sm font-bold text-slate-800 truncate">{{ $banner->title ?: 'Solo imagen (sin texto)' }}</p>
                                        <span class="text-[10px] font-black {{ $banner->is_active ? 'text-emerald-500' : 'text-slate-400' }} uppercase tracking-widest">{{ $banner->is_active ? 'Activo' : 'Inactivo' }}</span>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button wire:click="toggleStatus({{ $banner->id }})" class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:text-indigo-600 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </button>
                                        <button wire:click="edit({{ $banner->id }})" class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:text-indigo-600 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        </button>
                                        <button onclick="confirm('¿Borrar este banner?') || event.stopImmediatePropagation()" wire:click="delete({{ $banner->id }})" class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:text-red-500 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
