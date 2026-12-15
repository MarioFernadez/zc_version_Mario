<div class="bg-gray-50 text-gray-800">
    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-indigo-50/30 via-white to-white"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-16 pb-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 text-indigo-600 px-4 py-1.5 text-xs font-black uppercase tracking-widest border border-indigo-100">
                        Directorio + Comparador de precios
                    </span>
                    <h1 class="mt-6 text-4xl sm:text-6xl font-black tracking-tighter text-slate-900 leading-tight">
                        Quiénes somos
                    </h1>
                    <p class="mt-6 text-xl leading-relaxed text-slate-600">
                        Somos una plataforma que conecta a los
                        <strong class="text-slate-900">comercios de Encarnación</strong> con compradores locales
                        y con el público de <strong class="text-slate-900">Argentina</strong>. Brindamos
                        visibilidad confiable, <strong class="text-slate-900">comparación de precios</strong> y
                        contacto directo por <strong class="text-slate-900 font-black">WhatsApp</strong>. No vendemos
                        productos ni gestionamos cobros o envíos.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <div class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-sm text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 12l2 2 4-4 1.5 1.5L11 17l-4.5-4.5L9 12z" />
                            </svg>
                            Negocios verificados
                        </div>
                        <div class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-sm text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 4h18v2H3V4zm0 7h18v2H3v-2zm0 7h18v2H3v-2z" />
                            </svg>
                            Listas de precios públicas
                        </div>
                        <div class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-sm text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 2H4a2 2 0 00-2 2v16l4-4h14a2 2 0 002-2V4a2 2 0 00-2-2z" />
                            </svg>
                            Contacto directo por WhatsApp
                        </div>
                    </div>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('home') }}#tiendas" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-8 py-4 text-white font-black shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition transform hover:-translate-y-0.5">
                            Ver Tiendas
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-slate-200 px-8 py-4 font-black text-slate-800 hover:bg-slate-50 transition transform hover:-translate-y-0.5">
                            Quiero ser parte
                        </a>
                    </div>
                </div>
                <div class="relative px-4 lg:px-0 mt-8 lg:mt-0">
                    <div class="absolute -inset-6 -z-10 rounded-[3rem] bg-indigo-50/50 blur-2xl"></div>
                    <div class="rounded-[2.5rem] overflow-hidden shadow-2xl border-8 border-white bg-white rotate-2 hover:rotate-0 transition duration-500">
                        <img
                            src="https://i0.wp.com/encarnacion.gov.py/wp-content/uploads/2024/09/DJI_0431-scaled.jpg"
                            alt="Comercios de Encarnación"
                            class="w-full h-[450px] object-cover"
                        />
                    </div>
                    <div class="absolute -bottom-6 -right-2 rounded-2xl bg-white shadow-xl border border-slate-100 px-6 py-4 text-sm flex items-center gap-3">
                        <div class="bg-amber-100 p-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 1l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-8.5L2 8h7z" />
                            </svg>
                        </div>
                        <span class="text-slate-800 font-bold">
                            <strong class="text-indigo-600 font-black">+ Tiendas destacadas</strong> cada semana
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- QUÉ HACEMOS / CÓMO FUNCIONA --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-start">
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-10 transform transition hover:scale-[1.02]">
                <div class="h-14 w-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Qué hacemos</h2>
                <p class="mt-6 text-slate-600 leading-relaxed text-lg">
                    Damos visibilidad a comercios seleccionados y aprobados de
                    Encarnación y la región, publicando su información de contacto,
                    <strong class="text-slate-900">listas de precios</strong> y catálogos. Los usuarios
                    comparan y luego contactan <strong class="text-slate-900 font-black italic">directamente</strong> con la
                    tienda.
                </p>
                <ul class="mt-8 space-y-4 text-slate-700">
                    <li class="flex items-start gap-4 font-bold">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full bg-indigo-500 shrink-0"></span>
                        Directorio curado por zonas y rubros.
                    </li>
                    <li class="flex items-start gap-4 font-bold">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full bg-indigo-500 shrink-0"></span>
                        Comparación simple de precios.
                    </li>
                    <li class="flex items-start gap-4 font-bold">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full bg-indigo-500 shrink-0"></span>
                        Contacto por WhatsApp sin intermediarios.
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-10 transform transition hover:scale-[1.02]">
                <div class="h-14 w-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Cómo funciona</h2>
                <ol class="mt-6 space-y-6 text-slate-700">
                    <li class="flex items-start gap-5">
                        <span class="mt-0.5 inline-flex h-8 w-8 items-center justify-center rounded-xl bg-slate-900 text-white text-sm font-black shrink-0">
                            1
                        </span>
                        <span class="text-lg leading-snug">
                            Explorá tiendas por <strong class="text-slate-900">zonas</strong>, rubros o buscador.
                        </span>
                    </li>
                    <li class="flex items-start gap-5">
                        <span class="mt-0.5 inline-flex h-8 w-8 items-center justify-center rounded-xl bg-slate-900 text-white text-sm font-black shrink-0">
                            2
                        </span>
                        <span class="text-lg leading-snug">
                            Compará <strong class="text-slate-900 font-bold">listas de precios</strong> públicas.
                        </span>
                    </li>
                    <li class="flex items-start gap-5">
                        <span class="mt-0.5 inline-flex h-8 w-8 items-center justify-center rounded-xl bg-slate-900 text-white text-sm font-black shrink-0">
                            3
                        </span>
                        <span class="text-lg leading-snug">
                            Contactá por <strong class="text-slate-900 font-bold">WhatsApp</strong> y cerrá la compra directo con la tienda.
                        </span>
                    </li>
                </ol>
                <div class="mt-8 p-4 bg-slate-50 rounded-2xl border border-slate-100 border-dashed">
                    <p class="text-sm text-slate-500 italic">
                        * ZonaCompras no vende, no cobra ni envía productos. Las
                        transacciones son entre el comprador y el comercio.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ENFOQUE REGIONAL + SELLO DE CONFIANZA --}}
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-slate-900 skew-y-3 origin-right scale-x-150 -translate-y-20"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="text-white">
                    <h3 class="text-4xl font-black tracking-tight leading-tight">
                        Compromiso con Encarnación y la frontera
                    </h3>
                    <p class="mt-6 text-slate-300 text-xl leading-relaxed">
                        Potenciamos el comercio de <strong class="text-white font-black">Encarnación</strong> y el sur
                        del país, conectándolo también con el público de <strong class="text-white font-black">Argentina</strong>. 
                        Somos ciudad de frontera y aprovechamos esa ventaja para atraer más clientes a los negocios locales.
                    </p>
                    <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-sm p-6 transform hover:-translate-y-1 transition">
                            <p class="text-4xl font-black text-indigo-400">+5</p>
                            <p class="text-xs text-slate-400 mt-2 font-bold uppercase tracking-widest">zonas comerciales</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-sm p-6 transform hover:-translate-y-1 transition">
                            <p class="text-4xl font-black text-indigo-400">100%</p>
                            <p class="text-xs text-slate-400 mt-2 font-bold uppercase tracking-widest">negocios locales</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-sm p-6 transform hover:-translate-y-1 transition">
                            <p class="text-4xl font-black text-indigo-400">Región</p>
                            <p class="text-xs text-slate-400 mt-2 font-bold uppercase tracking-widest">Py + Ar</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 border border-slate-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="bg-indigo-600 p-3 rounded-2xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6l7-4z" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-black text-slate-900 tracking-tight">Sello de confianza</h3>
                    </div>
                    <ul class="space-y-5 text-slate-700">
                        <li class="flex items-start gap-4">
                            <div class="h-6 w-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <span class="text-lg leading-snug">Solo comercios <strong class="text-slate-900 font-bold">habilitados para vender en Encarnación</strong>.</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="h-6 w-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <span class="text-lg leading-snug">Perfiles revisados y <strong class="text-slate-900 font-bold">aprobados</strong> por nuestra plataforma.</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="h-6 w-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">✓</div>
                            <span class="text-lg leading-snug">Datos de contacto oficiales y actualizados.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- CÓMO UNIRSE --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-900 rounded-[3rem] text-white p-12 sm:p-20 shadow-2xl shadow-indigo-200 relative overflow-hidden group">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 h-80 w-80 bg-white/10 rounded-full blur-[100px] group-hover:bg-white/20 transition duration-700"></div>
            
            <div class="grid md:grid-cols-3 gap-12 items-center relative z-10">
                <div class="md:col-span-2">
                    <h3 class="text-4xl sm:text-5xl font-black tracking-tighter leading-tight">
                        ¿Tenés un negocio y querés sumarte?
                    </h3>
                    <p class="mt-6 text-indigo-100 text-xl font-medium leading-relaxed max-w-2xl text-balance">
                        Registrate, validá tu email, cargá los datos de tu tienda y
                        obtendrás tu perfil. Un administrador aprobará tu solicitud si
                        cumplís los requisitos.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-6">
                        <div class="flex items-center gap-3">
                            <div class="h-3 w-3 bg-indigo-300 rounded-full"></div>
                            <span class="text-sm font-bold opacity-80 uppercase tracking-widest">Validación Email</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="h-3 w-3 bg-indigo-300 rounded-full"></div>
                            <span class="text-sm font-bold opacity-80 uppercase tracking-widest">Perfil Propio</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="h-3 w-3 bg-indigo-300 rounded-full"></div>
                            <span class="text-sm font-bold opacity-80 uppercase tracking-widest">Aprobación Rápida</span>
                        </div>
                    </div>
                </div>
                <div class="flex md:justify-end">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-[2rem] bg-white text-indigo-600 px-10 py-5 text-lg font-black shadow-xl hover:bg-slate-50 transition transform hover:scale-110 active:scale-95">
                        Quiero ser parte
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIOS --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-32">
        <h3 class="text-3xl font-black text-slate-900 mb-12 flex items-center">
            <span class="bg-indigo-100 text-indigo-600 px-4 py-1 rounded-xl text-sm uppercase tracking-widest mr-4">Experiencias</span>
            Lo que dicen de nosotros
        </h3>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-sm hover:shadow-xl transition-shadow relative">
                <div class="absolute -top-4 -left-4 bg-indigo-600 text-white p-2 rounded-xl">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V12C14.017 13.1046 13.1216 14 12.017 14V21H14.017ZM6.017 21L6.017 18C6.017 16.8954 6.91243 16 8.017 16H11.017C11.5693 16 12.017 15.5523 12.017 15V9C12.017 8.44772 11.5693 8 11.017 8H7.017C6.46472 8 6.017 8.44772 6.017 9V12C6.017 13.1046 5.12157 14 4.017 14V21H6.017Z" /></svg>
                </div>
                <blockquote class="text-slate-600 text-lg leading-relaxed font-bold">
                    “Subimos nuestra lista y en dos días nos contactaron clientes que
                    no nos conocían.”
                </blockquote>
                <div class="mt-8 flex items-center gap-4">
                    <div class="h-10 w-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 font-black">V</div>
                    <div>
                        <p class="font-black text-slate-900 mb-0">Velvet Perfumería</p>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Zona Alta</p>
                    </div>
                </div>
            </div>

            <div class="bg-indigo-600 rounded-3xl p-8 shadow-xl shadow-indigo-200 relative transform md:-translate-y-4">
                <blockquote class="text-white text-lg leading-relaxed font-black mb-8 italic">
                    “Ideal para argentinos que cruzan a comprar. Todo está claro y
                    actualizado.”
                </blockquote>
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 bg-white/20 rounded-lg flex items-center justify-center text-white font-black">C</div>
                    <div>
                        <p class="font-black text-white mb-0">Cliente visitante</p>
                        <p class="text-xs text-white/60 font-bold uppercase tracking-wider">Posadas (AR)</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-sm hover:shadow-xl transition-shadow">
                <blockquote class="text-slate-600 text-lg leading-relaxed font-bold">
                    “Nos destacaron en portada y aumentó el tráfico al WhatsApp.”
                </blockquote>
                <div class="mt-8 flex items-center gap-4">
                    <div class="h-10 w-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 font-black">E</div>
                    <div>
                        <p class="font-black text-slate-900 mb-0">El Almacén del Chef</p>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Encarnación</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
