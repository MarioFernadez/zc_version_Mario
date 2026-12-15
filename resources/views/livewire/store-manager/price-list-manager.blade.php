<div class="py-12 bg-surface-container-low min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
            <div>
                <nav class="flex items-center space-x-2 text-sm font-bold text-slate-400 mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-primary transition">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('stores.index') }}" class="hover:text-primary transition">Mis Tiendas</a>
                    <span>/</span>
                    <span class="text-slate-900">Productos</span>
                </nav>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">
                    Catálogo de Productos: <span class="text-primary">{{ $store->name }}</span>
                </h1>
            </div>
            
            <div class="flex flex-wrap gap-3">
                <button wire:click="addItem" class="inline-flex items-center space-x-2 bg-white border border-outline-variant px-6 py-3 rounded-none text-slate-700 font-bold hover:bg-surface-container-low transition shadow-sm group">
                    <svg class="h-5 w-5 text-primary group-hover:rotate-90 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    <span>Agregar Producto</span>
                </button>
                <button wire:click="save" wire:loading.attr="disabled" class="inline-flex items-center space-x-2 bg-primary px-8 py-3 rounded-none text-white font-black hover:bg-primary-container transition shadow-xl shadow-none disabled:opacity-50 disabled:cursor-wait">

                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                    <span wire:loading.remove wire:target="save">Guardar Cambios</span>
                    <span wire:loading wire:target="save">Guardando...</span>
                </button>
            </div>
        </div>

        {{-- Actions Card --}}
        <div class="bg-white rounded-none p-8 shadow-none border border-outline-variant mb-10 overflow-hidden relative">
            <div class="absolute top-0 right-0 p-8 opacity-10">
                <svg class="h-40 w-40 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative z-10">
                <div class="space-y-4">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Importar catálogo</h3>
                    <label class="block w-full text-center p-6 border-2 border-dashed border-outline-variant rounded-none cursor-pointer hover:border-primary hover:bg-surface-container-low transition group">
                        <svg class="h-8 w-8 text-slate-300 mx-auto mb-2 group-hover:text-primary transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                        <span class="text-sm font-bold text-slate-500 group-hover:text-primary">Subir Archivo CSV</span>
                        <input type="file" wire:model="csvFile" class="hidden">
                    </label>
                </div>

                <div class="space-y-4">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Exportar lista</h3>
                    <div class="flex flex-col gap-3">
                        <button wire:click="downloadTxt" class="flex items-center space-x-3 p-4 bg-surface-container-low rounded-none font-bold text-slate-700 hover:bg-surface-container-low hover:text-primary transition">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <span>Descargar TXT Ticket</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-[10px] font-bold text-primary uppercase tracking-widest mb-4">¿Cómo funciona?</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 bg-surface-container-low rounded-none border border-outline-variant">
                            <span class="text-xs font-black text-primary mb-1 block">PASO 1</span>
                            <p class="text-[10px] font-bold text-on-surface leading-tight">Completa nombre y precio de cada producto.</p>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-none border border-outline-variant">
                            <span class="text-xs font-black text-primary mb-1 block">PASO 2</span>
                            <p class="text-[10px] font-bold text-on-surface leading-tight">Sube una foto para que destaque en el perfil.</p>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-none border border-outline-variant">
                            <span class="text-xs font-black text-primary mb-1 block">PASO 3</span>
                            <p class="text-[10px] font-bold text-on-surface leading-tight">Guarda cambios para ver el resultado.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($items as $index => $item)
                <div class="group bg-white rounded-none shadow-none border border-outline-variant overflow-hidden hover:border-primary hover:shadow-none transition duration-500">
                    {{-- Product Image Section --}}
                    <div class="relative h-48 bg-surface-container-low border-b border-outline-variant flex items-center justify-center group-hover:bg-surface-container-low/30 transition">
                        @if($item['image_url'])
                            <img src="{{ $item['image_url'] }}" class="h-full w-full object-contain p-4 group-hover:scale-105 transition duration-500">
                            <button wire:click="removeImage({{ $index }})" class="absolute top-4 right-4 bg-white/80 backdrop-blur-md p-2 rounded-xl text-red-500 hover:bg-red-500 hover:text-white transition shadow-sm">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        @elseif(isset($tempImages[$index]))
                            <div class="text-center">
                                <div class="animate-spin h-8 w-8 border-4 border-primary border-t-transparent rounded-full mx-auto mb-2"></div>
                                <span class="text-[10px] font-black text-primary uppercase">Cargando...</span>
                            </div>
                        @else
                            <div class="text-center group-hover:transform group-hover:scale-110 transition duration-500">
                                <div class="bg-white h-16 w-16 rounded-none shadow-sm border border-outline-variant flex items-center justify-center mx-auto mb-3">
                                    <svg class="h-8 w-8 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <label class="cursor-pointer text-xs font-black text-primary uppercase tracking-widest hover:text-primary">
                                    Subir Foto
                                    <input type="file" wire:model.live="tempImages.{{ $index }}" wire:change="uploadImage({{ $index }})" class="hidden">
                                </label>
                            </div>
                        @endif
                    </div>

                    {{-- Form Fields --}}
                    <div class="p-8 space-y-6">
                        <div class="space-y-1">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Producto</label>
                            <input type="text" wire:model.live="items.{{ $index }}.name" placeholder="Ej: Jabón de Coco"
                                class="w-full px-4 py-3 bg-surface-container-low border-transparent rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Precio (PYG)</label>
                                <input type="number" wire:model="items.{{ $index }}.price" placeholder="0"
                                    class="w-full px-4 py-3 bg-surface-container-low border-transparent rounded-none font-mono font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all text-sm">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Stock</label>
                                <input type="number" wire:model="items.{{ $index }}.stock" placeholder="0"
                                    class="w-full px-4 py-3 bg-surface-container-low border-transparent rounded-none font-mono font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all text-sm">
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Categoría</label>
                            <select wire:model="items.{{ $index }}.category" 
                                class="w-full px-4 py-3 bg-surface-container-low border-transparent rounded-none font-bold text-slate-600 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all text-xs">
                                <option value="">Seleccionar Categoría</option>
                                @foreach($availableCategories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                                <option value="OTROS">OTROS (General)</option>
                            </select>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button wire:click="removeItem({{ $index }})" class="text-slate-300 hover:text-red-500 transition p-2 rounded-xl hover:bg-red-50">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-32 text-center bg-white rounded-[4rem] border border-outline-variant shadow-none">
                    <div class="h-24 w-24 bg-surface-container-low rounded-none flex items-center justify-center mx-auto mb-6 transform -rotate-6">
                        <svg class="h-12 w-12 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900">Tu catálogo está vacío</h3>
                    <p class="text-slate-500 max-w-sm mx-auto mt-2">Empieza a añadir productos manualmente o sube un archivo CSV para configurarlo rápidamente.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Notification Toast --}}
    @if(session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
            class="fixed bottom-10 right-10 bg-primary text-white px-10 py-5 rounded-none shadow-2xl z-50 font-black flex items-center space-x-3">
             <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif
</div>
