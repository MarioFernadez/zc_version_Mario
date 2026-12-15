<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-black text-slate-900 mb-8 flex items-center gap-3">
             <div class="bg-indigo-600 p-2 rounded-xl text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
             </div>
             Constructor de Menús
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form / Editor -->
            <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-slate-100 h-fit sticky top-24">
                <h3 class="text-xl font-black mb-6 flex items-center gap-2">
                     {{ $isEditing ? '✎ Editar Enlace' : '✚ Nuevo Enlace' }}
                </h3>
                
                <form wire:submit.prevent="save" class="space-y-5">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nombre del Enlace</label>
                        <input wire:model="label" type="text" class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 font-bold" placeholder="Ej: Contacto">
                        @error('label') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">URL o Ruta</label>
                        <div class="relative">
                             <input wire:model="url" type="text" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-slate-500 font-medium" placeholder="/pagina-ejemplo">
                             <div class="mt-2 grid grid-cols-2 gap-2">
                                 @foreach($pages as $p)
                                     <button type="button" wire:click="$set('url', '/{{ $p->slug }}')" class="text-[10px] bg-slate-100 px-2 py-1 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition truncate italic">
                                         + {{ $p->title }}
                                     </button>
                                 @endforeach
                             </div>
                        </div>
                        @error('url') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Ubicación</label>
                            <select wire:model="location" class="w-full rounded-2xl border-slate-200 font-bold">
                                <option value="header">Navigation Bar (Top)</option>
                                <option value="footer">Footer Bar (Bottom)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Orden</label>
                            <input wire:model="order_index" type="number" class="w-full rounded-2xl border-slate-200 font-bold text-center">
                        </div>
                    </div>

                    <div class="flex space-x-3 pt-4 border-t border-slate-50">
                        <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl transition shadow-lg shadow-indigo-100 uppercase tracking-widest text-sm">
                            {{ $isEditing ? 'Actualizar' : 'Guardar' }}
                        </button>
                        @if($isEditing)
                            <button type="button" wire:click="resetFields" class="px-6 py-4 bg-slate-100 text-slate-400 font-black rounded-2xl hover:bg-slate-200 transition">✕</button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Menus List -->
            <div class="lg:col-span-2 space-y-12">
                @if(session()->has('message'))
                    <div class="p-5 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl font-black text-sm mb-6 flex items-center gap-3">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                        {{ session('message') }}
                    </div>
                @endif

                {{-- Header Group --}}
                <div>
                     <h4 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                        <span class="w-8 h-px bg-slate-200"></span> Header Menu
                     </h4>
                     <div class="space-y-3">
                         @foreach($menus->where('location', 'header') as $m)
                             <div class="bg-white p-4 rounded-2xl border {{ $menu_id == $m->id ? 'border-indigo-600 ring-2 ring-indigo-50 shadow-lg' : 'border-slate-100 hover:border-slate-300' }} transition-all flex items-center justify-between group">
                                 <div class="flex items-center gap-4">
                                     <div class="bg-indigo-50 text-indigo-400 text-xs font-black px-2 py-1 rounded-lg border border-indigo-100">#{{ $m->order_index }}</div>
                                     <div>
                                         <p class="font-black text-slate-900 group-hover:text-indigo-600 transition">{{ $m->label }}</p>
                                         <p class="text-[11px] text-slate-400 font-medium italic">{{ $m->url }}</p>
                                     </div>
                                 </div>
                                 <div class="flex items-center gap-2">
                                     <button wire:click="edit({{ $m->id }})" class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition border border-slate-100">
                                         <svg class="h-5 w-5 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                     </button>
                                     <button wire:click="delete({{ $m->id }})" onclick="confirm('¿Borrar este enlace?') || event.stopImmediatePropagation()" class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:bg-red-50 hover:text-red-600 transition border border-slate-100">
                                         <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                     </button>
                                 </div>
                             </div>
                         @endforeach
                     </div>
                </div>

                {{-- Footer Group --}}
                <div>
                     <h4 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                        <span class="w-8 h-px bg-slate-200"></span> Footer Menu
                     </h4>
                     <div class="space-y-3">
                         @foreach($menus->where('location', 'footer') as $m)
                             <div class="bg-white p-4 rounded-2xl border {{ $menu_id == $m->id ? 'border-indigo-600 ring-2 ring-indigo-50 shadow-lg' : 'border-slate-100 hover:border-slate-300' }} transition-all flex items-center justify-between group">
                                 <div class="flex items-center gap-4">
                                     <div class="bg-emerald-50 text-emerald-400 text-xs font-black px-2 py-1 rounded-lg border border-emerald-100">#{{ $m->order_index }}</div>
                                     <div>
                                         <p class="font-black text-slate-900 group-hover:text-emerald-600 transition">{{ $m->label }}</p>
                                         <p class="text-[11px] text-slate-400 font-medium italic">{{ $m->url }}</p>
                                     </div>
                                 </div>
                                 <div class="flex items-center gap-2">
                                     <button wire:click="edit({{ $m->id }})" class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:bg-emerald-50 hover:text-emerald-600 transition border border-slate-100">
                                         <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                     </button>
                                     <button wire:click="delete({{ $m->id }})" onclick="confirm('¿Borrar este enlace?') || event.stopImmediatePropagation()" class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:bg-red-50 hover:text-red-600 transition border border-slate-100">
                                         <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                     </button>
                                 </div>
                             </div>
                         @endforeach
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>
