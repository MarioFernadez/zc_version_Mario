<div class="py-6 bg-surface-container-low min-h-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header Navigation --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <nav class="flex items-center space-x-2 text-sm font-bold text-slate-400 mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-primary transition">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('stores.index') }}" class="hover:text-primary transition">Mis Tiendas</a>
                    <span>/</span>
                    <span class="text-slate-900">{{ $isEditing ? 'Editar' : 'Crear' }}</span>
                </nav>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">
                    {{ $isEditing ? 'Configuración de Tienda' : 'Configurar Nueva Tienda' }}
                </h1>
            </div>
            
            @if($isEditing)
                <a href="{{ route('stores.public', $store->slug) }}" target="_blank" class="inline-flex items-center space-x-2 bg-white border border-outline-variant px-6 py-3 rounded-none text-slate-700 font-bold hover:bg-surface-container-low transition shadow-sm">
                    <svg class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    <span>Ver Perfil Público</span>
                </a>
            @endif
        </div>

        <div class="flex flex-col lg:flex-row gap-6 items-start" x-data="{ mobileMenuOpen: true }">
            {{-- Navigation Sidebar (compacto, sin cortes al hacer scroll) --}}
            <div class="w-full lg:w-64 shrink-0 transition-all" :class="mobileMenuOpen ? 'block' : 'hidden lg:block'">
                <div class="bg-white rounded-none shadow-sm border border-outline-variant lg:sticky lg:top-4 p-3 space-y-1 max-h-[calc(100vh-6rem)] overflow-y-auto custom-scrollbar">
                    @php
                        $items_sidebar = [
                            ['id' => 'info', 'label' => 'Información Básica', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                            ['id' => 'contact', 'label' => 'Contacto', 'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
                            ['id' => 'location', 'label' => 'Ubicación y Horarios', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                            ['id' => 'payment', 'label' => 'Pagos y Envíos', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            ['id' => 'products', 'label' => 'Productos', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                            ['id' => 'metrics', 'label' => 'Métricas', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                            ['id' => 'appearance', 'label' => 'Apariencia', 'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.828 2.828a2 2 0 010 2.828l-1.657 1.657M7 10a1 1 0 100-2 1 1 0 000 2z'],
                        ];

                        if ($this->store->plan->has_api_sync ?? false) {
                            $items_sidebar[] = ['id' => 'sync', 'label' => 'Vinculación POS', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'];
                        }
                    @endphp

                    @foreach($items_sidebar as $item)
                        <button type="button"
                            wire:click="$set('activeSection', '{{ $item['id'] }}')"
                            @click="mobileMenuOpen = false"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-none transition duration-200 group {{ $activeSection === $item['id'] ? 'bg-primary text-white' : 'text-slate-600 hover:bg-surface-container-low' }}">
                            <svg class="h-5 w-5 shrink-0 {{ $activeSection === $item['id'] ? 'text-white' : 'text-slate-400 group-hover:text-primary' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="font-bold text-sm whitespace-nowrap">{{ $item['label'] }}</span>
                        </button>
                    @endforeach

                    @if($isEditing)
                        <div class="h-px w-full bg-slate-100 my-2"></div>
                        <a href="{{ route('stores.subscription', $store->id) }}" 
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-none text-amber-600 hover:bg-amber-50 transition duration-200 group shrink-0">
                            <svg class="h-5 w-5 text-amber-500 group-hover:text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            <span class="font-bold text-sm whitespace-nowrap">Mi Plan</span>
                        </a>
                    @endif

                    <div class="mt-3 pt-3 border-t border-outline-variant">
                        <button wire:click="save" wire:loading.attr="disabled" class="w-full bg-secondary hover:bg-on-secondary-container disabled:opacity-50 text-white font-bold px-4 py-3 rounded-none transition flex items-center justify-center space-x-2 shrink-0 text-sm">
                            <span wire:loading wire:target="save" class="animate-spin h-4 w-4 border-2 border-white border-t-transparent rounded-full"></span>
                            <svg wire:loading.remove wire:target="save" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                            <span>Guardar</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Main Form Content --}}
            <div class="w-full lg:flex-1 min-w-0 transition-all" :class="!mobileMenuOpen ? 'block' : 'hidden lg:block'">
                {{-- Back to Menu Mobile Button --}}
                <div class="lg:hidden mb-6">
                    <button @click="mobileMenuOpen = true" class="flex items-center space-x-2 text-primary font-bold hover:text-indigo-700 transition">
                        <div class="bg-surface-container-low p-2 rounded-xl">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </div>
                        <span>Volver al Menú</span>
                    </button>
                </div>

                <div class="w-full bg-white rounded-none shadow-none border border-outline-variant relative">
                    <div class="p-8 md:p-12 pb-12">
                        {{-- Top Actions Bar (Inside Card) --}}
                        <div class="flex items-center justify-between mb-8 border-b border-slate-50 pb-6">
                            <div class="flex items-center space-x-2">
                                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Editando configuración</span>
                            </div>
                            <button wire:click="save" wire:loading.attr="disabled" class="bg-secondary hover:bg-on-secondary-container disabled:opacity-50 text-white font-black px-8 py-3 rounded-none transition shadow-lg shadow-emerald-50 text-sm flex items-center space-x-2">
                                <span wire:loading wire:target="save" class="animate-spin h-4 w-4 border-2 border-white border-t-transparent rounded-full"></span>
                                <svg wire:loading.remove wire:target="save" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                <span>Guardar</span>
                            </button>
                        </div>
                    
                    @if($activeSection === 'info')
                        <div class="space-y-8 animate-in fade-in slide-in-from-right-4 duration-500">
                            <div class="flex items-center space-x-4 mb-10">
                                <div class="h-14 w-14 bg-red-100 text-red-600 rounded-none flex items-center justify-center">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                </div>
                                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Información Básica</h2>
                            </div>

                            <div class="grid grid-cols-1 gap-8">
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Nombre de la Tienda</label>
                                    <input type="text" wire:model.live="name" placeholder="Ej: María - Magia en tu cabello -" 
                                        class="w-full px-6 py-4 bg-slate-100 border-transparent rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-red-500 transition-all text-lg">
                                    @error('name') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                    @error('slug') <span class="text-red-500 text-xs font-bold block mt-1">Este nombre ya está en uso o genera un enlace duplicado.</span> @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Descripción del Negocio</label>
                                    <textarea wire:model="description" rows="4" placeholder="Cuéntanos sobre tu negocio..." 
                                        class="w-full px-6 py-4 bg-slate-100 border-transparent rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-red-500 transition-all"></textarea>
                                    @error('description') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>



                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="space-y-2">
                                        <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Categoría</label>
                                        <div class="relative">
                                            <select wire:model="category_id" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all appearance-none">
                                                <option value="">Seleccionar Categoría</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('category_id') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Zona</label>
                                        <div class="relative">
                                            <select wire:model="zone_id" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all appearance-none">
                                                <option value="">Seleccionar Zona</option>
                                                @foreach($zones as $zone)
                                                    <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('zone_id') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($activeSection === 'contact')
                        <div class="space-y-8 animate-in fade-in slide-in-from-right-4 duration-500">
                            <div class="flex items-center space-x-4 mb-10">
                                <div class="h-14 w-14 bg-indigo-100 text-primary rounded-none flex items-center justify-center">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                </div>
                                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Información de Contacto</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">WhatsApp (Público)</label>
                                    <input type="text" wire:model="whatsapp" placeholder="+595 981 000 000" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                    @error('whatsapp') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Sitio Web (Enlace)</label>
                                    <div class="relative">
                                        <input type="text" wire:model="website" placeholder="https://mi-tienda.com" class="w-full px-12 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-300 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" /></svg>
                                    </div>
                                    @error('website') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Email de Consultas</label>
                                    <input type="email" wire:model="contact_email" placeholder="hola@tienda.com" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                    @error('contact_email') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Instagram Usuario</label>
                                    <input type="text" wire:model="instagram" placeholder="@mi_tienda" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                    @error('instagram') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Facebook Página</label>
                                    <input type="text" wire:model="facebook" placeholder="nombre_pagina" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                    @error('facebook') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">TikTok Usuario</label>
                                    <input type="text" wire:model="tiktok" placeholder="@mi_tienda_tk" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                    @error('tiktok') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($activeSection === 'location')
                        <div class="space-y-8 animate-in fade-in slide-in-from-right-4 duration-500">
                            <div class="flex items-center space-x-4 mb-10">
                                <div class="h-14 w-14 bg-amber-100 text-amber-600 rounded-none flex items-center justify-center">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                </div>
                                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Ubicación y Horarios</h2>
                            </div>

                            <div class="space-y-8">
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Dirección Física Completa</label>
                                    <textarea wire:model="address" rows="3" placeholder="Ej: Calle Principal c/ Mariscal Estigarribia..." class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all"></textarea>
                                    @error('address') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="space-y-2">
                                        <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Google Maps Link</label>
                                        <input type="url" wire:model="google_maps_url" placeholder="https://goo.gl/maps/..." class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                        @error('google_maps_url') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Horarios (Texto Libre)</label>
                                        <input type="text" wire:model="hours_text" placeholder="Ej: Lun a Sáb de 08:00 a 19:00" class="w-full px-6 py-4 bg-slate-100 border border-outline-variant rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                        @error('hours_text') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($activeSection === 'payment')
                        <div class="space-y-8 animate-in fade-in slide-in-from-right-4 duration-500">
                            <div class="flex items-center space-x-4 mb-10">
                                <div class="h-14 w-14 bg-emerald-100 text-secondary rounded-none flex items-center justify-center">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Pagos y Envíos</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                                <div>
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block mb-6">Métodos de Pago Aceptados</label>
                                    <div class="grid grid-cols-1 gap-4">
                                        @foreach($paymentMethods as $method)
                                            <label class="flex items-center p-4 bg-surface-container-low rounded-none cursor-pointer border-2 border-transparent transition-all hover:border-emerald-200 has-[:checked]:bg-emerald-50 has-[:checked]:border-emerald-500">
                                                <input type="checkbox" wire:model="selectedPaymentMethods" value="{{ $method->id }}" class="hidden">
                                                <span class="text-2xl mr-3">{{ $method->icon }}</span>
                                                <span class="font-bold text-slate-700">{{ $method->display_name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-black text-slate-400 uppercase tracking-widest block mb-6">Destinos de Envío</label>
                                    <div class="grid grid-cols-1 gap-4">
                                        @foreach($shippingDestinations as $dest)
                                            <label class="flex items-center p-4 bg-surface-container-low rounded-none cursor-pointer border-2 border-transparent transition-all hover:border-outline-variant has-[:checked]:bg-surface-container-low has-[:checked]:border-primary">
                                                <input type="checkbox" wire:model="selectedShippingDestinations" value="{{ $dest->id }}" class="hidden">
                                                <div class="h-6 w-6 bg-indigo-100 rounded flex items-center justify-center mr-3">
                                                     <svg class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                                </div>
                                                <span class="font-bold text-slate-700">{{ $dest->display_name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($activeSection === 'products')
                        <div class="space-y-8 animate-in fade-in slide-in-from-right-4 duration-500">
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-10">
                                <div class="flex items-center space-x-4">
                                    <div class="h-14 w-14 bg-indigo-100 text-primary rounded-none flex items-center justify-center">
                                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                    </div>
                                    <div>
                                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Catálogo de Productos</h2>
                                        @php
                                            $pLimit = $this->store->plan->product_limit ?? 30;
                                            $pCount = count($this->items);
                                            $pPercent = $pLimit > 0 ? min(100, ($pCount / $pLimit) * 100) : 0;
                                            $pColorClass = $pPercent > 90 ? 'bg-red-500' : ($pPercent > 70 ? 'bg-amber-500' : 'bg-primary');
                                        @endphp
                                        <div class="mt-2 flex items-center space-x-3">
                                            <div class="w-48 h-2 bg-slate-100 rounded-full overflow-hidden border border-outline-variant">
                                                <div class="h-full {{ $pColorClass }} transition-all duration-1000" style="width: {{ $pPercent }}%"></div>
                                            </div>
                                            <span class="text-[10px] font-black uppercase tracking-widest {{ $pPercent > 90 ? 'text-red-500' : 'text-slate-400' }}">
                                                {{ $pCount }} / {{ $pLimit > 0 ? $pLimit : '∞' }} Productos
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-3">
                                    @if($sync_mode === 'api')
                                        <div class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-bold flex items-center space-x-2 border border-red-100">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            <span>Sincronización activa: Gestiona desde tu POS</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2">
                                             <button type="button" wire:click="downloadTemplate" 
                                                 class="inline-flex items-center space-x-1.5 bg-white border border-outline-variant text-slate-600 px-4 py-2 rounded-xl text-xs font-black hover:bg-surface-container-low transition-all shadow-sm">
                                                 <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                                 <span>Plantilla</span>
                                             </button>
                                             
                                             <label class="inline-flex items-center space-x-1.5 bg-white border border-outline-variant text-slate-600 px-4 py-2 rounded-xl text-xs font-black hover:bg-surface-container-low transition-all shadow-sm cursor-pointer">
                                                 <div wire:loading wire:target="importFile" class="flex items-center">
                                                     <div class="animate-spin h-4 w-4 border-2 border-primary border-t-transparent rounded-full"></div>
                                                 </div>
                                                 <div wire:loading.remove wire:target="importFile" class="flex items-center space-x-1.5">
                                                     <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                                     <span>Importar CSV</span>
                                                 </div>
                                                 <input type="file" wire:model.live="importFile" class="hidden">
                                             </label>
                                             
                                             <button type="button" wire:click="addItem" 
                                                 class="inline-flex items-center space-x-1.5 bg-primary text-white px-5 py-2.5 rounded-xl text-xs font-black hover:bg-primary-container transition-all shadow-lg shadow-none transform active:scale-95">
                                                 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                                 <span>Nuevo Producto</span>
                                             </button>
                                         </div>
                                    @endif
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full border-separate border-spacing-y-3">
                                    <thead>
                                        <tr class="text-left">
                                            <th class="px-6 py-2 text-xs font-black text-slate-400 uppercase tracking-widest">Imagen</th>
                                            <th class="px-6 py-2 text-xs font-black text-slate-400 uppercase tracking-widest">Producto</th>
                                            <th class="px-6 py-2 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Precio</th>
                                            <th class="px-6 py-2 text-xs font-black text-slate-400 uppercase tracking-widest">Categoría</th>
                                            <th class="px-6 py-2 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Stock</th>
                                            @if($sync_mode !== 'api')
                                                <th class="px-6 py-2 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Acciones</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($items as $index => $item)
                                            <tr class="bg-surface-container-low hover:bg-slate-100/80 transition-colors group rounded-none">
                                                <td class="px-6 py-4 rounded-l-2xl">
                                                    <div class="w-16 h-16 bg-white rounded-xl border border-outline-variant overflow-hidden flex items-center justify-center relative shadow-sm">
                                                        @if(!empty($item['image_urls']))
                                                            <img src="{{ $item['image_urls'][0] }}" class="w-full h-full object-contain p-1">
                                                        @else
                                                            <svg class="h-6 w-6 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="font-bold text-slate-700">{{ $item['name'] }}</div>
                                                </td>
                                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                                    <div class="font-mono font-bold text-slate-700 tabular-nums">Gs. {{ number_format($item['price'] ?: 0, 0, ',', '.') }}</div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-slate-500">{{ $item['category'] ?: 'General' }}</div>
                                                </td>
                                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                                    <div class="font-bold text-slate-600 tabular-nums">{{ $item['stock'] ?: 0 }}</div>
                                                </td>
                                                @if($sync_mode !== 'api')
                                                    <td class="px-4 py-3 rounded-r-2xl text-center whitespace-nowrap">
                                                        <div class="flex items-center justify-center space-x-1">
                                                            <button type="button" wire:click="editProduct({{ $index }})" title="Editar producto" class="p-2 text-primary hover:bg-red-50 rounded-none transition-all">
                                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                            </button>
                                                            <button type="button" wire:click="removeItem({{ $index }})" title="Eliminar producto" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-none transition-all">
                                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                            </button>
                                                        </div>
                                                	</td>
                                                @endif
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="py-20 text-center">
                                                    <div class="flex flex-col items-center">
                                                        <svg class="h-16 w-16 text-slate-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                                        <p class="text-slate-400 font-bold italic">Tu catálogo está vacío.</p>
                                                        <p class="text-slate-300 text-sm mt-1">Usa los botones superiores para empezar.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if($activeSection === 'sync')
                        <div class="space-y-8 animate-in fade-in slide-in-from-right-4 duration-500">
                            <div class="flex items-center space-x-4 mb-10">
                                <div class="h-14 w-14 bg-indigo-100 text-primary rounded-none flex items-center justify-center">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                                </div>
                                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Vinculación con POS</h2>
                            </div>

                            <div class="space-y-10">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <button type="button" wire:click="$set('sync_mode', 'manual')" 
                                        class="p-8 rounded-none border-2 transition-all text-left group {{ $sync_mode === 'manual' ? 'border-indigo-600 bg-surface-container-low/50' : 'border-outline-variant bg-white hover:border-outline-variant' }}">
                                        <div class="h-12 w-12 rounded-xl {{ $sync_mode === 'manual' ? 'bg-primary text-white' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center mb-6 group-hover:scale-110 transition">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        </div>
                                        <h3 class="font-black text-slate-900 mb-2">Modo Manual (Catálogo)</h3>
                                        <p class="text-xs text-slate-500 font-bold leading-relaxed">Gestiona tus productos y fotos directamente desde este panel o subiendo un CSV.</p>
                                    </button>

                                    <button type="button" wire:click="$set('sync_mode', 'api')" 
                                        class="p-8 rounded-none border-2 transition-all text-left group {{ $sync_mode === 'api' ? 'border-red-600 bg-red-50/50' : 'border-outline-variant bg-white hover:border-outline-variant' }}">
                                        <div class="h-12 w-12 rounded-xl {{ $sync_mode === 'api' ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center mb-6 group-hover:scale-110 transition">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                        </div>
                                        <h3 class="font-black text-slate-900 mb-2">Modo Automático (POS)</h3>
                                        <p class="text-xs text-slate-500 font-bold leading-relaxed">Sincroniza tus productos, precios y stock en tiempo real desde tu sistema POS.</p>
                                    </button>
                                </div>

                                @if($sync_mode === 'api')
                                    <div class="bg-slate-900 rounded-none p-10 text-white space-y-8 animate-in zoom-in-95 duration-300">
                                        <div class="flex items-center space-x-3">
                                            <div class="h-3 w-3 bg-red-500 rounded-full animate-pulse"></div>
                                            <span class="text-xs font-black uppercase tracking-widest text-slate-400">Datos de Conexión</span>
                                        </div>

                                        <div class="space-y-6">
                                            <div class="space-y-2">
                                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">URL del Marketplace</label>
                                                <div class="flex items-center space-x-4 bg-slate-800 p-4 rounded-none border border-slate-700">
                                                    <code class="flex-1 text-sm font-bold text-primary">{{ url('/') }}</code>
                                                </div>
                                            </div>

                                            <div class="space-y-2">
                                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Tu Clave Secreta (API Token)</label>
                                                <div class="flex items-center space-x-4 bg-slate-800 p-4 rounded-none border border-slate-700">
                                                    <input type="text" readonly value="{{ $api_token ?: 'No generada aún' }}" 
                                                        class="flex-1 bg-transparent border-transparent focus:ring-0 text-sm font-mono text-white placeholder-slate-600">
                                                    <button type="button" wire:click="generateToken" class="bg-primary hover:bg-surface-container-low0 text-white px-4 py-2 rounded-xl font-bold text-xs transition">
                                                        {{ $api_token ? 'Regenerar' : 'Generar' }}
                                                    </button>
                                                </div>
                                                <p class="text-[10px] text-slate-500 font-bold italic">⚠️ Nunca compartas esta clave. Es la que usa tu POS para actualizar tu tienda.</p>
                                            </div>
                                        </div>

                                        <div class="pt-4 border-t border-slate-800">
                                            <div class="flex items-start space-x-4">
                                                <div class="h-10 w-10 bg-slate-800 rounded-xl flex items-center justify-center shrink-0">
                                                    <svg class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                </div>
                                                <p class="text-xs text-slate-400 font-medium leading-relaxed">
                                                    Para activar la sincronización, abre tu sistema **POS**, ve a **Ajustes > Conectividad** y pega el URL y el Token en los campos correspondientes.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($activeSection === 'metrics')
                        <div class="space-y-12 animate-in fade-in slide-in-from-right-4 duration-500 relative">
                            <div class="flex items-center space-x-4">
                                <div class="h-14 w-14 bg-indigo-100 text-primary rounded-none flex items-center justify-center">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                </div>
                                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Métricas y Analytics</h2>
                            </div>

                            @if($this->store->plan->has_analytics ?? false)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Visitas -->
                                    <div class="bg-surface-container-low border border-outline-variant rounded-none p-10 flex flex-col items-center justify-center text-center shadow-xl shadow-indigo-50">
                                        <div class="h-12 w-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-primary mb-6">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </div>
                                        <div class="text-[10px] font-black text-primary uppercase tracking-widest mb-2">Visitas al Perfil</div>
                                        <div class="text-6xl font-black text-slate-900 tracking-tighter">{{ number_format($visitCount) }}</div>
                                    </div>

                                    <!-- WhatsApp Clicks -->
                                    <div class="bg-emerald-50 border border-emerald-100 rounded-none p-10 flex flex-col items-center justify-center text-center shadow-xl shadow-emerald-50">
                                        <div class="h-12 w-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-secondary mb-6">
                                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                                        </div>
                                        <div class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mb-2">Clicks en WhatsApp</div>
                                        <div class="text-6xl font-black text-slate-900 tracking-tighter">{{ number_format($contactCount) }}</div>
                                    </div>
                                </div>

                                <!-- Popular Products -->
                                <div class="space-y-6">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Productos con más interés</h3>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Basado en clicks</span>
                                    </div>
                                    
                                    <div class="bg-surface-container-low rounded-none overflow-hidden">
                                        <table class="w-full text-left">
                                            <thead>
                                                <tr class="border-b border-outline-variant">
                                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Producto</th>
                                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Clicks</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100">
                                                @forelse($popularProducts as $prod)
                                                    <tr class="hover:bg-white transition-colors">
                                                        <td class="px-8 py-5 font-bold text-slate-700">{{ $prod['product_name'] }}</td>
                                                        <td class="px-8 py-5 font-black text-primary text-right">{{ $prod['total'] }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2" class="px-8 py-10 text-center text-slate-400 font-bold italic">Aún no hay datos de productos.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @else
                                <!-- Lock Screen Gate -->
                                <div class="relative min-h-[400px] flex items-center justify-center overflow-hidden rounded-[3rem]">
                                    {{-- Blurred background placeholder --}}
                                    <div class="absolute inset-0 bg-slate-100/50 backdrop-blur-xl flex flex-col p-12 space-y-8 blur-md">
                                        <div class="h-24 bg-white/50 rounded-none w-full"></div>
                                        <div class="grid grid-cols-2 gap-8">
                                            <div class="h-40 bg-white/50 rounded-none"></div>
                                            <div class="h-40 bg-white/50 rounded-none"></div>
                                        </div>
                                    </div>

                                    <div class="relative z-10 text-center space-y-8 max-w-md px-6">
                                        <div class="h-24 w-24 bg-white rounded-none shadow-2xl shadow-none flex items-center justify-center mx-auto transform -rotate-12 border-4 border-white">
                                            <svg class="h-12 w-12 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002-2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-3xl font-black text-slate-900 tracking-tight mb-4">Estadísticas No Disponibles</h3>
                                            <p class="text-slate-600 font-medium leading-relaxed">
                                                Estás en el plan <strong>Básico</strong>. Actualiza a un plan <strong>Premium</strong> para desbloquear analíticas en tiempo real y conocer mejor a tus clientes.
                                            </p>
                                        </div>
                                        <a href="{{ route('stores.subscription', $store->id) }}" class="inline-flex items-center space-x-3 bg-primary hover:bg-primary-container text-white font-black px-10 py-5 rounded-none transition shadow-xl shadow-none">
                                            <span>Mejorar Plan Ahora</span>
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($activeSection === 'appearance')
                        <div class="space-y-12 animate-in fade-in slide-in-from-right-4 duration-500">
                            <div class="flex items-center space-x-4 mb-10">
                                <div class="h-14 w-14 bg-purple-100 text-purple-600 rounded-none flex items-center justify-center">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.828 2.828a2 2 0 010 2.828l-1.657 1.657M7 10a1 1 0 100-2 1 1 0 000 2z" /></svg>
                                </div>
                                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Apariencia de la Tienda</h2>
                            </div>

                            <div class="space-y-8">
                                <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Imagen de Portada (Banner)</label>
                                <div class="relative w-full h-48 bg-slate-100 rounded-none border-2 border-dashed border-outline-variant overflow-hidden flex items-center justify-center group @error('cover_image') border-red-500 @enderror">
                                    @if($cover_image)
                                        <img src="{{ $cover_image->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($store->cover_image)
                                        <img src="{{ asset('storage/' . $store->cover_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="text-center text-slate-400">
                                            <svg class="h-10 w-10 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            <span class="font-bold">Subir foto de fondo</span>
                                        </div>
                                    @endif
                                    <label class="absolute inset-0 cursor-pointer flex items-center justify-center bg-slate-900/0 group-hover:bg-slate-900/20 transition-all">
                                        <input type="file" wire:model.live="cover_image" class="hidden">
                                    </label>
                                </div>
                                <p class="text-xs text-slate-400 font-bold italic">Tamaño recomendado: 1200x400px. Esta imagen aparecerá detrás del logo en tu perfil público.</p>
                                @error('cover_image') <span class="text-red-500 text-[10px] font-black uppercase mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-8 pt-8 border-t border-outline-variant">
                                <label class="text-sm font-black text-slate-400 uppercase tracking-widest block">Logotipo del Negocio</label>
                                <div class="flex items-center space-x-10 p-10 bg-surface-container-low rounded-none border border-outline-variant border-dashed @error('logo') border-red-500 @enderror">
                                    <div class="h-40 w-40 bg-white rounded-none shadow-xl border border-outline-variant overflow-hidden flex items-center justify-center p-4">
                                        @if($logo)
                                            <img src="{{ $logo->temporaryUrl() }}" class="h-full w-full object-contain">
                                        @elseif($store->logo)
                                            <img src="{{ asset('storage/' . $store->logo) }}" class="h-full w-full object-contain">
                                        @else
                                            <div class="text-slate-200 text-5xl font-black">{{ substr($name ?: '?', 0, 1) }}</div>
                                        @endif
                                    </div>
                                    <div class="space-y-4">
                                        <p class="text-sm text-slate-500 font-medium">Recomendado: Fondo blanco o transparente.<br>Tamaño ideal: 500x500px.</p>
                                        <label class="inline-flex items-center px-8 py-3 bg-white border-2 border-outline-variant rounded-none font-black text-slate-700 cursor-pointer hover:border-primary hover:text-primary transition">
                                            <span>Subir Nuevo Logo</span>
                                            <input type="file" wire:model.live="logo" class="hidden">
                                        </label>
                                        @error('logo') <span class="text-red-500 text-[10px] font-black uppercase mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
                
            </div>
        </div>

    {{-- Product Modal --}}
    @if($showProductModal)
        <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" wire:click="resetModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-none text-left overflow-visible shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full animate-in zoom-in-95 duration-200">
                    <div class="p-8 md:p-10">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight" id="modal-title">
                                {{ $editingProductIndex !== null ? 'Editar Producto' : 'Nuevo Producto' }}
                            </h3>
                            <button wire:click="resetModal" class="text-slate-400 hover:text-slate-600 transition">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <div class="space-y-6">
                            {{-- Multi Image Upload (con vista previa instantánea, spinner y errores claros) --}}
                            @php
                                $imageLimit = $this->store->plan->images_per_product ?? $this->store->plan->product_image_limit ?? 1;
                                $allImages = $newProduct['image_urls'] ?? [];
                            @endphp
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">
                                    Fotos del Producto (Límite: {{ $imageLimit }})
                                </label>
                                <div class="grid grid-cols-3 gap-4">
                                    @for($i = 0; $i < $imageLimit; $i++)
                                        @php
                                            $tempFile = $modalImages[$i] ?? null;
                                            $hasTempFile = is_object($tempFile) && method_exists($tempFile, 'getMimeType');
                                            $tempPreviewSrc = null;
                                            if ($hasTempFile) {
                                                try {
                                                    $rawBytes = @file_get_contents($tempFile->getRealPath());
                                                    if ($rawBytes !== false && strlen($rawBytes) <= 4194304) {
                                                        $tempPreviewSrc = 'data:' . $tempFile->getMimeType() . ';base64,' . base64_encode($rawBytes);
                                                    }
                                                } catch (\Throwable $e) {
                                                    $tempPreviewSrc = null;
                                                }
                                            }
                                        @endphp
                                        <div class="relative group aspect-square bg-surface-container-low rounded-none border-2 border-dashed border-outline-variant hover:border-primary transition-colors overflow-hidden flex items-center justify-center">
                                            @if(isset($allImages[$i]))
                                                <img src="{{ $allImages[$i] }}" alt="Foto producto" class="h-full w-full object-contain p-2">
                                                <button type="button" wire:click="removeImageByIndex({{ $i }})" title="Quitar imagen" class="absolute top-1.5 right-1.5 bg-red-600 text-white rounded-full p-1 shadow-lg">
                                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            @elseif($tempPreviewSrc)
                                                <img src="{{ $tempPreviewSrc }}" alt="Vista previa" class="h-full w-full object-contain p-2">
                                                <button type="button" wire:click="removeModalImage({{ $i }})" title="Quitar imagen" class="absolute top-1.5 right-1.5 bg-red-600 text-white rounded-full p-1 shadow-lg">
                                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            @else
                                                <label class="w-full h-full flex flex-col items-center justify-center cursor-pointer p-2 text-center">
                                                    <div wire:loading wire:target="modalImages.{{ $i }}" class="flex flex-col items-center justify-center gap-1">
                                                        <div class="animate-spin h-5 w-5 border-2 border-primary border-t-transparent rounded-full"></div>
                                                        <span class="text-[10px] font-bold text-slate-500">Subiendo...</span>
                                                    </div>
                                                    <div wire:loading.remove wire:target="modalImages.{{ $i }}" class="flex flex-col items-center justify-center">
                                                        <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                                        <span class="block text-[10px] font-bold text-slate-500 mt-1">Agregar foto</span>
                                                    </div>
                                                    <input type="file"
                                                           accept="image/*"
                                                           wire:model.live="modalImages.{{ $i }}"
                                                           class="sr-only">
                                                </label>
                                            @endif
                                        </div>
                                    @endfor
                                </div>
                                @error('modalImages.*')
                                    <p class="text-red-600 text-xs font-bold">{{ $message }}</p>
                                @enderror
                                <p class="text-[10px] text-slate-400 font-bold italic">Formatos: JPG, PNG o WEBP (Máx. 4MB)</p>
                            </div>

                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nombre del Producto</label>
                                    <input type="text" wire:model="newProduct.name" class="w-full px-5 py-3 bg-surface-container-low border-transparent rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                    @error('newProduct.name') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-1"
                                         x-data="{
                                            raw: @entangle('newProduct.price'),
                                            display: '',
                                            format(val) {
                                                const digits = String(val ?? '').replace(/\D/g, '');
                                                if (!digits) return '';
                                                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                                            },
                                            init() {
                                                this.display = this.format(this.raw);
                                                this.$watch('raw', value => {
                                                    const formatted = this.format(value);
                                                    if (this.display !== formatted) this.display = formatted;
                                                });
                                            },
                                            onInput(e) {
                                                const digits = e.target.value.replace(/\D/g, '');
                                                this.raw = digits ? parseInt(digits, 10) : '';
                                                this.display = this.format(digits);
                                            }
                                         }">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Precio (Gs.)</label>
                                        <input type="text"
                                               inputmode="numeric"
                                               x-model="display"
                                               @input="onInput($event)"
                                               placeholder="Ej: 50.000"
                                               class="w-full px-5 py-3 bg-surface-container-low border-transparent rounded-none font-mono font-bold text-slate-700 tabular-nums focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                        @error('newProduct.price') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Stock</label>
                                        <input type="number" wire:model="newProduct.stock" class="w-full px-5 py-3 bg-surface-container-low border-transparent rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                    </div>
                                </div>

                                {{-- Selector único inteligente de Categoría (busca o crea en 1 solo campo, igual en PC y Android) --}}
                                <div class="space-y-1 relative"
                                     x-data="{
                                        open: false,
                                        query: @entangle('newProduct.category'),
                                        options: @js(collect($productCategories)->push('General')->unique()->values()->all()),
                                        get filtered() {
                                            const q = (this.query || '').trim().toLowerCase();
                                            if (!q) return this.options;
                                            return this.options.filter(o => o.toLowerCase().includes(q));
                                        },
                                        get exactMatch() {
                                            const q = (this.query || '').trim().toLowerCase();
                                            return !q || this.options.some(o => o.toLowerCase() === q);
                                        },
                                        pick(val) {
                                            this.query = val;
                                            this.open = false;
                                        }
                                     }"
                                     @click.away="open = false">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Categoría</label>
                                    <div class="relative">
                                        <input type="text"
                                               x-model="query"
                                               @focus="open = true"
                                               @input="open = true"
                                               autocomplete="off"
                                               placeholder="Buscar o escribir categoría (Ej: Celulares, Calzados...)"
                                               class="w-full px-5 pr-10 py-3 bg-surface-container-low border-transparent rounded-none font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all">
                                        <button type="button"
                                                @click="open = !open"
                                                aria-label="Desplegar categorías"
                                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700">
                                            <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div x-show="open"
                                         x-cloak
                                         class="absolute left-0 right-0 mt-1.5 bg-white border border-outline-variant shadow-xl z-40">
                                        <div class="p-2 max-h-44 overflow-y-auto grid grid-cols-2 gap-1.5">
                                            <template x-for="opt in filtered" :key="opt">
                                                <button type="button"
                                                        @click="pick(opt)"
                                                        :class="(query || '').toLowerCase() === opt.toLowerCase() ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface-container-low/70 text-slate-700 border-transparent hover:border-outline-variant hover:bg-surface-container-low'"
                                                        class="w-full text-left px-3 py-2 text-xs font-semibold border transition-colors flex items-center justify-between gap-2">
                                                    <span class="truncate" x-text="opt"></span>
                                                    <span x-show="(query || '').toLowerCase() === opt.toLowerCase()" class="text-[11px] font-bold shrink-0">✓</span>
                                                </button>
                                            </template>
                                        </div>
                                        <template x-if="!exactMatch && (query || '').trim().length > 0">
                                            <div class="border-t border-outline-variant p-1.5 bg-surface-container-low/50">
                                                <button type="button"
                                                        @click="pick(query.trim())"
                                                        class="w-full text-left px-3 py-2 text-xs font-bold text-primary hover:bg-red-50 transition-colors flex items-center gap-1.5">
                                                    <span>+ Crear nueva categoría:</span>
                                                    <span class="underline" x-text="query.trim()"></span>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="space-y-1">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Descripción</label>
                                    <textarea wire:model="newProduct.description" rows="3" placeholder="Describe tu producto (especificaciones, garantía, etc.)" class="w-full px-5 py-3 bg-surface-container-low border-transparent rounded-none font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-on-surface transition-all resize-none"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 flex gap-3">
                            <button wire:click="resetModal" class="flex-1 px-6 py-4 rounded-none font-bold text-slate-500 hover:bg-surface-container-low transition">Cancelar</button>
                            <button wire:click="saveProduct" class="flex-[2] bg-primary text-white px-6 py-4 rounded-none font-black shadow-xl shadow-none hover:bg-primary-container transition transform active:scale-95">
                                {{ $editingProductIndex !== null ? 'Guardar Cambios' : 'Añadir Producto' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
            class="fixed bottom-10 right-10 bg-secondary text-white px-10 py-5 rounded-none shadow-2xl z-50 font-black animate-bounce transition-all">
            {{ session('message') }}
        </div>
    @endif
</div>
