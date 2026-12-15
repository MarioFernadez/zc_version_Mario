<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-black text-slate-900 mb-8">Gestionar Carrusel Home</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form -->
            <div class="bg-white p-8 rounded-3xl shadow-xl border border-slate-100 h-fit sticky top-24">
                <h3 class="text-xl font-bold mb-6">{{ $isEditing ? 'Editar Slide' : 'Nuevo Slide' }}</h3>
                
                <form wire:submit.prevent="save" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Título</label>
                        <input wire:model="title" type="text" class="w-full rounded-xl border-slate-200">
                        @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Descripción</label>
                        <textarea wire:model="description" class="w-full rounded-xl border-slate-200"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Imagen (Recomendado 1920x600)</label>
                        <input wire:model="image" type="file" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        
                        @if ($image)
                            <div class="mt-4 rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                                <img src="{{ $image->temporaryUrl() }}" class="w-full h-32 object-cover">
                            </div>
                        @elseif($image_url)
                            <div class="mt-4 rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                                <img src="{{ $image_url }}" class="w-full h-32 object-cover">
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Posición</label>
                            <input wire:model="position" type="number" class="w-full rounded-xl border-slate-200">
                        </div>
                        <div class="flex items-center mt-8">
                            <label class="flex items-center cursor-pointer">
                                <input wire:model="is_active" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-2 text-sm font-bold text-slate-700 text-nowrap">¿Activo?</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Link (Opcional)</label>
                        <input wire:model="link" type="text" placeholder="/tienda/nombre" class="w-full rounded-xl border-slate-200">
                    </div>

                    <div class="flex space-x-3 pt-4 border-t border-slate-100">
                        <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-indigo-200">
                            {{ $isEditing ? 'Actualizar' : 'Guardar' }}
                        </button>
                        @if($isEditing)
                            <button type="button" wire:click="resetFields" class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Cancelar</button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- List -->
            <div class="lg:col-span-2 space-y-4">
                @if(session()->has('message'))
                    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl font-bold text-sm mb-6">
                        {{ session('message') }}
                    </div>
                @endif

                @foreach($slides as $slide)
                    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm hover:border-indigo-300 transition-all flex items-center space-x-6">
                        <div class="h-24 w-40 bg-slate-100 rounded-2xl overflow-hidden border border-slate-200 shrink-0">
                            <img src="{{ $slide->image_url }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2">
                                <span class="bg-slate-100 text-slate-500 text-[10px] font-black px-2 py-0.5 rounded-full border border-slate-200">ORDEN #{{ $slide->position }}</span>
                                @if(!$slide->is_active)
                                    <span class="bg-red-100 text-red-600 text-[10px] font-black px-2 py-0.5 rounded-full border border-red-200 italic">INACTIVO</span>
                                @endif
                            </div>
                            <h4 class="text-lg font-bold text-slate-900 mt-1">{{ $slide->title }}</h4>
                            <p class="text-slate-500 text-sm line-clamp-1 truncate">{{ $slide->description }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button wire:click="edit({{ $slide->id }})" class="p-3 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition shadow-sm border border-indigo-100">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                            </button>
                            <button wire:click="delete({{ $slide->id }})" onclick="confirm('¿Eliminar slide?') || event.stopImmediatePropagation()" class="p-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition shadow-sm border border-red-100">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
