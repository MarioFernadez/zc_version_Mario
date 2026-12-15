<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">Catálogo de Productos Maestro</h1>
                <p class="mt-2 text-slate-500 font-medium text-lg italic">Centraliza y unifica la comparación de precios en todo el marketplace</p>
            </div>
            <button wire:click="create" class="px-6 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-3xl font-black shadow-xl shadow-indigo-100 transition-all transform hover:scale-105 flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Nuevo Producto Maestro
            </button>
        </div>

        <!-- Main Actions Bar -->
        <div class="bg-white p-6 rounded-3xl shadow-xl shadow-slate-100 border border-slate-100 mb-8 flex flex-col md:flex-row gap-4 items-center justify-between sticky top-4 z-20 backdrop-blur-xl bg-white/90">
            <div class="relative w-full md:w-1/2">
                <input wire:model.live="search" type="text" placeholder="Buscar por nombre, marca o categoría..." 
                       class="w-full h-14 pl-12 pr-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-500/10 font-bold placeholder:text-slate-400">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <span class="text-sm font-black text-slate-400 uppercase tracking-widest whitespace-nowrap">{{ $masterProducts->total() }} registrados</span>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($masterProducts as $product)
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden hover:shadow-2xl hover:shadow-indigo-200/30 transition-all duration-500 group relative">
                    
                    <!-- Official Label -->
                    <div class="absolute top-6 left-6 z-10 px-4 py-1.5 bg-indigo-600 text-white text-[10px] uppercase font-black rounded-full shadow-lg">Official Item</div>

                    <!-- Actions Overlay (Hover) -->
                    <div class="absolute top-6 right-6 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col gap-2">
                        <button wire:click="edit({{ $product->id }})" class="p-3 bg-white hover:bg-indigo-50 text-indigo-600 rounded-2xl shadow-xl ring-1 ring-slate-100 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                        </button>
                        <button wire:click="delete({{ $product->id }})" onclick="confirm('¿Borrar definitivamente?') || event.stopImmediatePropagation()"
                                class="p-3 bg-white hover:bg-red-50 text-red-600 rounded-2xl shadow-xl ring-1 ring-slate-100 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.34 12m-4.72 0-.34-12M4.5 6.342 6.096 4.908A2.25 2.25 0 0 1 7.477 4.5h9.046a2.25 2.25 0 0 1 1.381.408l1.596 1.434m-17.018 0a44.97 44.97 0 0 1 8.51-1.342m8.51 1.342a44.97 44.97 0 0 1-8.51 1.342m0 0a44.31 44.31 0 0 1-4.708-.288l-.946-6.142A2.25 2.25 0 0 0 8.084 2H3.916a2.25 2.25 0 0 0-2.176 1.812l-.946 6.142a44.31 44.31 0 0 1-4.708.288" /></svg>
                        </button>
                    </div>

                    <!-- Image Header -->
                    <div class="h-64 bg-slate-50 flex items-center justify-center p-8 overflow-hidden relative">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="h-full w-full object-contain filter drop-shadow-2xl transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="h-full w-full flex items-center justify-center bg-indigo-50 rounded-3xl border-4 border-dashed border-indigo-200">
                                <svg class="h-16 w-16 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                            </div>
                        @endif
                        
                        <!-- Pulse Ring for items with zero links -->
                        @if($product->products_count === 0)
                            <div class="absolute bottom-4 right-4 h-4 w-4 bg-red-500 rounded-full shadow-[0_0_15px_rgba(239,68,68,0.5)] animate-pulse"></div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-8">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] uppercase font-black rounded-lg border border-slate-200">{{ $product->brand ?: 'Sin Marca' }}</span>
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] uppercase font-black rounded-lg border border-indigo-100">{{ $product->category ?: 'General' }}</span>
                        </div>
                        
                        <h3 class="text-xl font-black text-slate-900 line-clamp-1 mb-2">{{ $product->name }}</h3>
                        <p class="text-slate-400 text-sm font-medium line-clamp-2 leading-relaxed mb-6">{{ $product->description ?: 'Sin descripción detallada por el momento.' }}</p>

                        <!-- Footer Stats -->
                        <div class="pt-6 border-t border-slate-50 flex items-center justify-between">
                            <div class="flex items-center">
                                <span class="h-10 w-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-black shadow-lg shadow-indigo-100 mr-3">
                                    {{ $product->products_count }}
                                </span>
                                <div class="flex flex-col">
                                    <span class="text-[10px] uppercase font-black text-slate-400 tracking-wider leading-none">Vincularon</span>
                                    <span class="text-xs font-black text-slate-700 tracking-tight">Tiendas asociadas</span>
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-[10px] uppercase font-black text-slate-400 tracking-wider">SKU Interno</span>
                                <span class="text-xs font-bold text-slate-400">#M-{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-32 text-center opacity-40 grayscale">
                    <svg class="h-32 w-32 mx-auto mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" /></svg>
                    <h3 class="text-2xl font-black">Tu catálogo maestro está vacío</h3>
                    <p class="mt-2 font-bold italic">Comienza creando un producto oficial para unificar precios</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $masterProducts->links() }}
        </div>

        <!-- Editor Modal -->
        @if($showModal)
            <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity" aria-hidden="true" wire:click="resetFields && (showModal = false)"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div class="inline-block align-bottom bg-white rounded-[3rem] text-left overflow-hidden shadow-2xl shadow-indigo-200 transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-white">
                        <div class="p-10">
                            <h3 class="text-3xl font-black text-slate-900 mb-8">{{ $editingId ? 'Editar Producto Maestro' : 'Nuevo Registro Maestro' }}</h3>
                            
                            <div class="grid grid-cols-2 gap-8">
                                <!-- Basic Info -->
                                <div class="col-span-2">
                                    <label class="block text-[10px] uppercase font-black text-slate-400 tracking-widest mb-2">Nombre Oficial del Producto</label>
                                    <input wire:model="name" type="text" placeholder="Ej: iPhone 15 Pro Max 256GB" 
                                           class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-500/10 font-bold placeholder:text-slate-300">
                                    @error('name') <span class="text-red-500 text-xs font-bold mt-1 inline-block">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-span-1">
                                    <label class="block text-[10px] uppercase font-black text-slate-400 tracking-widest mb-2">Categoría</label>
                                    <input wire:model="category" type="text" placeholder="Ej: Celulares" 
                                           class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-500/10 font-bold placeholder:text-slate-300">
                                </div>

                                <div class="col-span-1">
                                    <label class="block text-[10px] uppercase font-black text-slate-400 tracking-widest mb-2">Marca</label>
                                    <input wire:model="brand" type="text" placeholder="Ej: Apple" 
                                           class="w-full h-14 px-6 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-500/10 font-bold placeholder:text-slate-300">
                                </div>

                                <div class="col-span-2">
                                    <label class="block text-[10px] uppercase font-black text-slate-400 tracking-widest mb-2">Descripción General (Opcional)</label>
                                    <textarea wire:model="description" rows="3" placeholder="Detalles que aparecerán en la pantalla principal del comparador..." 
                                              class="w-full px-6 py-4 bg-slate-50 border-none rounded-3xl focus:ring-4 focus:ring-indigo-500/10 font-bold placeholder:text-slate-300"></textarea>
                                </div>

                                <!-- Image Upload -->
                                <div class="col-span-2">
                                    <label class="block text-[10px] uppercase font-black text-slate-400 tracking-widest mb-2">Imagen Representativa (Oficial)</label>
                                    <div class="flex items-center gap-6">
                                        <div class="h-32 w-32 bg-slate-50 rounded-[2rem] border-2 border-dashed border-indigo-200 flex items-center justify-center overflow-hidden shrink-0">
                                            @if($image)
                                                <img src="{{ $image->temporaryUrl() }}" class="h-full w-full object-cover">
                                            @elseif($existingImage)
                                                <img src="{{ asset('storage/' . $existingImage) }}" class="h-full w-full object-cover text-indigo-100">
                                            @else
                                                <svg class="h-10 w-10 text-indigo-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                                            @endif
                                        </div>
                                        <input type="file" wire:model="image" class="text-sm font-bold text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all cursor-pointer">
                                    </div>
                                    @error('image') <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="mt-12 flex gap-4">
                                <button wire:click="save" class="flex-1 h-14 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black shadow-xl shadow-indigo-100 transition-all">
                                    {{ $editingId ? 'Guardar Cambios' : 'Crear Producto Maestro' }}
                                </button>
                                <button wire:click="$set('showModal', false)" class="px-8 h-14 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-black transition-all">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
