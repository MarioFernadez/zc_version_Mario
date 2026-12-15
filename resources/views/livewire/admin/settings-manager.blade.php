<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Configuración Global</h2>
                <p class="text-slate-500 italic mt-1 font-medium">Controla los textos, SEO y estado del sitio desde un solo lugar</p>
            </div>
            
            <button wire:click="clearCache" class="bg-white border border-slate-200 text-slate-600 px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-50 transition shadow-sm flex items-center space-x-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                <span>Limpiar Caché</span>
            </button>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-[1.5rem] font-bold text-sm flex items-center shadow-sm">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100 ring-1 ring-slate-100">
            <div class="p-8 md:p-10">
                <form wire:submit.prevent="save" class="space-y-8">
                    @foreach($settings as $index => $setting)
                        @php
                            $labels = [
                                'site_name' => 'Nombre del Sitio',
                                'site_description' => 'Descripción SEO / Meta Description',
                                'contact_whatsapp' => 'WhatsApp de Contacto (Visible)',
                                'maintenance_mode' => 'Estado del Sitio',
                                'site_email' => 'Email del Sitio',
                                'footer_text' => 'Texto del Pie de Página',
                                'facebook_url' => 'Enlace de Facebook',
                                'instagram_url' => 'Enlace de Instagram',
                                'tiktok_url' => 'Enlace de TikTok',
                                'top_message_text' => 'Texto de la Barra Superior',
                                'top_message_active' => 'Mostrar Barra Superior',
                            ];
                            $label = $labels[$setting['key']] ?? ucwords(str_replace('_', ' ', $setting['key']));
                        @endphp

                        <div class="space-y-3">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest pl-1">{{ $label }}</label>
                            
                            @if($setting['key'] === 'site_description' || $setting['key'] === 'footer_text')
                                <textarea wire:model="settings.{{ $index }}.value" rows="3" class="w-full px-5 py-4 bg-slate-50 border-transparent rounded-[1.5rem] font-bold text-slate-700 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300"></textarea>
                            @elseif($setting['key'] === 'maintenance_mode')
                                <div class="relative">
                                    <select wire:model="settings.{{ $index }}.value" class="w-full px-5 py-4 bg-slate-50 border-transparent rounded-[1.5rem] font-bold text-slate-700 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 appearance-none transition-all duration-300">
                                        <option value="off">Sitio Activo (En vivo)</option>
                                        <option value="on">Modo Mantenimiento (Cerrado al público)</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                </div>
                            @elseif($setting['key'] === 'top_message_active')
                                <div class="relative">
                                    <select wire:model="settings.{{ $index }}.value" class="w-full px-5 py-4 bg-slate-50 border-transparent rounded-[1.5rem] font-bold text-slate-700 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 appearance-none transition-all duration-300">
                                        <option value="on">Activado (Visible)</option>
                                        <option value="off">Desactivado (Oculto)</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                </div>
                            @else
                                <input type="text" wire:model="settings.{{ $index }}.value" class="w-full px-5 py-4 bg-slate-50 border-transparent rounded-[1.5rem] font-bold text-slate-700 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300">
                            @endif

                            @error('settings.' . $index . '.value') 
                                <span class="text-rose-500 text-[11px] font-bold pl-1 italic">{{ $message }}</span> 
                            @enderror
                        </div>
                    @endforeach

                    <div class="pt-8 border-t border-slate-50 flex justify-end">
                        <button type="submit" wire:loading.attr="disabled" class="group relative bg-indigo-600 text-white px-12 py-5 rounded-[1.5rem] font-black shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition animate-all active:scale-95 flex items-center space-x-3 overflow-hidden">
                            <span wire:loading.remove class="flex items-center space-x-2">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                <span>Guardar Configuración</span>
                            </span>
                            <span wire:loading class="flex items-center space-x-2">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Procesando...</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-8 bg-amber-50 rounded-3xl p-6 border border-amber-100 flex items-start space-x-5 shadow-sm">
            <div class="bg-amber-100 p-3 rounded-2xl text-amber-600 shadow-inner">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <h4 class="font-black text-amber-900 text-sm italic uppercase tracking-wider">Impacto Inmediato</h4>
                <p class="text-xs text-amber-700 font-bold mt-1 leading-relaxed opacity-80">Cualquier cambio guardado aquí se reflejará instantáneamente en el marketplace para todos los visitantes gracias a nuestro sistema de sincronización de caché.</p>
            </div>
        </div>
    </div>
</div>
