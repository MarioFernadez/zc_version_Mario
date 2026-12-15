<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">Gestión de Cotizaciones</h2>
                    <p class="text-slate-500 text-sm">Define el valor de otras monedas respecto al Guaraní (PYG).</p>
                </div>
                <button wire:click="addRate" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl font-bold text-sm transition">
                    + Agregar Moneda
                </button>
            </div>

            @if (session()->has('message'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                    <svg class="h-5 w-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                    {{ session('message') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 rounded-2xl border border-red-100 text-red-600 text-sm font-bold animate-fade-in shadow-sm">
                    <div class="flex items-center mb-2">
                        <svg class="h-5 w-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        Hubo errores de validación. Por favor, asegúrate de llenar todos los campos de cada moneda (Código, Símbolo y Valor) correctamente.
                    </div>
                </div>
            @endif

            <div class="space-y-4">
                <div class="grid grid-cols-12 gap-4 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <div class="col-span-3">Código (ISO)</div>
                    <div class="col-span-2">Símbolo</div>
                    <div class="col-span-4">Valor en Guaraníes (1 x Valor)</div>
                    <div class="col-span-3 text-right">Acciones</div>
                </div>

                @foreach($rates as $index => $rate)
                    <div class="grid grid-cols-12 gap-4 items-center bg-slate-50 p-4 rounded-2xl border border-slate-100 group hover:bg-white hover:shadow-lg transition duration-300">
                        <div class="col-span-3">
                            <input type="text" wire:model="rates.{{ $index }}.currency_code" placeholder="p.ej. USD" 
                                class="w-full bg-transparent border-none focus:ring-0 font-black text-slate-700 uppercase">
                        </div>
                        <div class="col-span-2">
                            <input type="text" wire:model="rates.{{ $index }}.symbol" placeholder="p.ej. $" 
                                class="w-full bg-transparent border-none focus:ring-0 font-bold text-slate-500">
                        </div>
                        <div class="col-span-4 flex items-center space-x-3">
                            <span class="text-slate-400 font-bold text-xs">1 {{ $rates[$index]['currency_code'] ?: '?' }} =</span>
                            <div class="relative flex-1">
                                <input type="number" wire:model="rates.{{ $index }}.rate_to_pyg" 
                                    class="w-full bg-white border-slate-200 rounded-lg focus:border-indigo-500 focus:ring-indigo-500 font-black text-slate-800 pr-10">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-300 uppercase">PYG</span>
                            </div>
                        </div>
                        <div class="col-span-3 text-right">
                            @if(isset($rate['id']))
                                <button onclick="confirm('¿Eliminar esta moneda?') || event.stopImmediatePropagation()" wire:click="deleteRate({{ $rate['id'] }})" class="text-red-400 hover:text-red-600 p-2 transition">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 pt-8 border-t border-slate-100 flex justify-end">
                <button wire:click="save" class="bg-slate-900 hover:bg-black text-white px-10 py-4 rounded-2xl font-black transition transform active:scale-95 shadow-xl">
                    Guardar Cambios
                </button>
            </div>
        </div>
    </div>
</div>
