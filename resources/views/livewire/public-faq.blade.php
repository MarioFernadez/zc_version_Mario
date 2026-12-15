<div class="bg-gray-50 text-gray-800 pb-32">
    {{-- HERO FAQ --}}
    <section class="relative overflow-hidden pt-20 pb-16">
        <div class="absolute inset-0 bg-gradient-to-b from-indigo-50/50 via-white to-white"></div>
        <div class="relative mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 text-indigo-600 px-4 py-1.5 text-xs font-black uppercase tracking-widest border border-indigo-100 mb-6">
                Centro de Ayuda
            </span>
            <h1 class="text-4xl sm:text-6xl font-black tracking-tighter text-slate-900 leading-tight mb-8 text-balance">
                Preguntas Frecuentes (FAQ)
            </h1>
            <p class="text-xl leading-relaxed text-slate-500 max-w-2xl mx-auto">
                Resolvé tus dudas sobre <strong class="text-indigo-600">ZonaCompras</strong> y descubrí cómo potenciar tu experiencia en nuestra plataforma.
            </p>
        </div>
    </section>

    {{-- FAQ ACCORDIONS --}}
    <section class="relative mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 pt-8">
        <div x-data="{ active: 1 }" class="space-y-4">
            
            {{-- 1. ¿Cómo funciona? --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 1 ? null : 1)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿Cómo funciona ZonaCompras?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 1 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 1" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg">
                        <p class="font-bold">
                            ZonaCompras es un directorio digital y comparador de precios que conecta a compradores con comercios de Encarnación, la región y también con el público de Argentina (ciudad de frontera). Podés explorar tiendas, comparar listas de precios y contactar de forma directa por WhatsApp.
                        </p>
                        <p class="mt-4 p-4 bg-amber-50 rounded-2xl border border-amber-100 text-amber-800 text-sm font-bold flex items-center gap-3 italic">
                            <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                            No vendemos productos ni gestionamos cobros o envíos.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 2. ¿Qué es? --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 2 ? null : 2)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿Qué es ZonaCompras?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 2 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 2" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg font-bold">
                        Es un directorio digital y comparador de precios que conecta a los compradores con los comercios de Encarnación y el sur del país.
                    </div>
                </div>
            </div>

            {{-- 3. Ventas y Compras --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 3 ? null : 3)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿Venta directa, pagos y envíos?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 3 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 3" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg font-bold">
                        La compra se realiza directamente con la tienda. Confirmá precios, disponibilidad y condiciones antes de pagar. El comercio es el único encargado de gestionar el cobro y la logística del envío.
                    </div>
                </div>
            </div>

            {{-- 4. Requisitos Negocios --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 4 ? null : 4)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿Cualquier negocio puede aparecer?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 4 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 4" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg font-bold">
                        Sí, siempre que cumpla con los requisitos operativos y esté formalmente habilitado para vender en Encarnación o su zona de influencia.
                    </div>
                </div>
            </div>

            {{-- 5. Por qué comparador --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 5 ? null : 5)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿Por qué es un comparador de precios?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 5 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 5" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg font-bold">
                        Porque permite visualizar y comparar listas de precios de distintas tiendas en una misma plataforma, facilitando la toma de decisiones para el comprador.
                    </div>
                </div>
            </div>

            {{-- 6. Zonas --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 6 ? null : 6)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿En qué zona funciona?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 6 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 6" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg font-bold">
                        Nuestro foco principal es la ciudad de Encarnación y alrededores, aprovechando el alcance estratégico hacia Argentina debido a nuestra ubicación fronteriza.
                    </div>
                </div>
            </div>

            {{-- 7. Seguridad --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 7 ? null : 7)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿Es seguro comprar desde aquí?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 7 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 7" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg font-bold">
                        Sí. Los contactos publicados pertenecen a comercios reales que han pasado por un proceso de revisión y aprobación por nuestro equipo administrativo.
                    </div>
                </div>
            </div>

            {{-- 8. Cómo agrego una tienda --}}
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition duration-300">
                <button @click="active = (active === 8 ? null : 8)" class="w-full flex items-center justify-between p-6 sm:p-8 text-left focus:outline-none">
                    <span class="text-lg sm:text-xl font-black text-slate-900 group-hover:text-indigo-600 transition tracking-tight">¿Cómo agrego una tienda?</span>
                    <svg class="h-6 w-6 text-slate-400 transform transition-transform duration-300" :class="{ 'rotate-180 text-indigo-500': active === 8 }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="active === 8" x-collapse x-cloak>
                    <div class="px-6 sm:px-8 pb-8 text-slate-600 leading-relaxed text-lg">
                        <ol class="space-y-4">
                            <li class="flex items-start gap-4 font-bold">
                                <span class="bg-indigo-600 text-white h-7 w-7 rounded-lg flex items-center justify-center text-xs font-black shrink-0">1</span>
                                Registrate en la plataforma.
                            </li>
                            <li class="flex items-start gap-4 font-bold">
                                <span class="bg-indigo-600 text-white h-7 w-7 rounded-lg flex items-center justify-center text-xs font-black shrink-0">2</span>
                                Validá tu correo electrónico.
                            </li>
                            <li class="flex items-start gap-4 font-bold">
                                <span class="bg-indigo-600 text-white h-7 w-7 rounded-lg flex items-center justify-center text-xs font-black shrink-0">3</span>
                                Cargá los datos de tu tienda para generar tu perfil de comercio.
                            </li>
                            <li class="flex items-start gap-4 font-bold">
                                <span class="bg-indigo-600 text-white h-7 w-7 rounded-lg flex items-center justify-center text-xs font-black shrink-0">4</span>
                                Un administrador revisará y aprobará tu solicitud según los requisitos.
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

        </div>

        {{-- CONTACT CTA --}}
        <div class="mt-20 bg-gradient-to-r from-emerald-500 to-teal-700 rounded-[3rem] p-10 sm:p-16 text-white shadow-2xl shadow-emerald-100 relative overflow-hidden group">
             <div class="absolute top-0 right-0 -mr-20 -mt-20 h-80 w-80 bg-white/10 rounded-full blur-[100px] group-hover:bg-white/20 transition duration-700"></div>
             <div class="relative z-10 text-center">
                 <h3 class="text-3xl sm:text-4xl font-black mb-4">¿Tenés otra pregunta?</h3>
                 <p class="text-emerald-50 text-xl font-medium mb-10">Podés escribir por WhatsApp y te responden a la brevedad.</p>
                 <a href="https://wa.me/595981762444" target="_blank" class="inline-flex items-center gap-3 bg-white text-emerald-600 px-10 py-5 rounded-3xl font-black text-lg shadow-xl hover:bg-emerald-50 transition transform hover:scale-110 active:scale-95">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                    Contactar por WhatsApp
                 </a>
             </div>
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-indigo-600 font-black uppercase tracking-widest hover:text-indigo-800 transition">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Volver al inicio
            </a>
        </div>
    </section>
</div>
