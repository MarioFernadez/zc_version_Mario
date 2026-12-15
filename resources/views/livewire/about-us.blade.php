<div class="bg-surface text-on-surface min-h-screen">
    @section('meta_title', '¿Quiénes Somos? | ' . ($globalSettings['site_name'] ?? 'ZonaCompras'))
    @section('meta_description', 'Conoce más sobre ZonaCompras, el directorio digital y comparador de precios líder en Encarnación y la región.')

    {{-- Editorial Hero --}}
    <section class="border-b border-outline-variant bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 items-stretch">
            <div class="lg:col-span-7 py-12 lg:pr-10 flex flex-col justify-between gap-8 lg:border-r lg:border-outline-variant">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-primary"></span>
                        <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">DIRECTORIO + COMPARADOR DE PRECIOS</span>
                    </div>
                    <h1 class="font-display text-4xl sm:text-5xl font-bold tracking-tight text-on-surface">Quiénes somos</h1>
                    <p class="font-body text-base sm:text-lg leading-relaxed text-on-surface-variant">
                        Somos una plataforma que conecta a los <strong class="text-on-surface">comercios de Encarnación</strong> con compradores locales y con el público de <strong class="text-on-surface">Argentina</strong>. Brindamos visibilidad confiable, <strong class="text-on-surface">comparación de precios</strong> y contacto directo por <strong class="text-on-surface">WhatsApp</strong>. No vendemos productos ni gestionamos cobros o envíos.
                    </p>

                    <div class="flex flex-wrap gap-2 pt-2">
                        <span class="px-3 py-1.5 bg-surface-container-low border border-outline-variant font-mono text-[11px] uppercase tracking-wider text-on-surface">✓ Negocios verificados</span>
                        <span class="px-3 py-1.5 bg-surface-container-low border border-outline-variant font-mono text-[11px] uppercase tracking-wider text-on-surface">✓ Listas de precios públicas</span>
                        <span class="px-3 py-1.5 bg-surface-container-low border border-outline-variant font-mono text-[11px] uppercase tracking-wider text-secondary">✓ Directo por WhatsApp</span>
                    </div>

                    <div class="pt-4 flex flex-wrap gap-3">
                        <a href="{{ route('stores.public_list') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                            Ver Tiendas →
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-surface text-on-surface border border-on-surface rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-surface-container-low transition-colors">
                            Quiero ser parte
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 py-10 lg:pl-10 flex flex-col justify-between gap-4">
                <div class="border border-outline-variant bg-surface-container-low overflow-hidden flex-1 min-h-[260px]">
                    <img src="https://i0.wp.com/encarnacion.gov.py/wp-content/uploads/2024/09/DJI_0431-scaled.jpg" alt="Comercios de Encarnación" class="w-full h-full object-cover" />
                </div>
                <div class="flex items-center justify-between border-t border-outline-variant pt-3">
                    <span class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">ENCARNACIÓN · PERLA DEL SUR</span>
                    <span class="font-mono text-[11px] uppercase tracking-wider text-primary font-bold">+ Tiendas cada semana</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Qué hacemos / Cómo funciona --}}
    <section class="border-b border-outline-variant bg-surface-container-low py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-6 items-stretch">
            <div class="bg-surface border border-outline-variant p-8 flex flex-col gap-4">
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">01 · PROPÓSITO</span>
                <h2 class="font-headline text-2xl font-bold text-on-surface">Qué hacemos</h2>
                <p class="font-body text-sm sm:text-base text-on-surface-variant leading-relaxed">
                    Damos visibilidad a comercios seleccionados y aprobados de Encarnación y la región, publicando su información de contacto, <strong class="text-on-surface">listas de precios</strong> y catálogos. Los usuarios comparan y contactan <strong class="text-on-surface">directamente</strong> con la tienda.
                </p>
                <ul class="space-y-2.5 text-sm text-on-surface pt-2">
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 bg-primary shrink-0"></span>Directorio curado por zonas y rubros.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 bg-primary shrink-0"></span>Comparación simple de precios en múltiples monedas.</li>
                    <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 bg-primary shrink-0"></span>Contacto por WhatsApp sin intermediarios.</li>
                </ul>
            </div>

            <div class="bg-surface border border-outline-variant p-8 flex flex-col gap-4">
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-secondary">02 · PROCESO</span>
                <h2 class="font-headline text-2xl font-bold text-on-surface">Cómo funciona</h2>
                <ol class="space-y-3 text-sm text-on-surface">
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-6 w-6 items-center justify-center bg-on-surface text-surface font-mono text-xs font-bold shrink-0">1</span>
                        <span>Explorá tiendas por <strong>zonas</strong>, rubros o buscador.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-6 w-6 items-center justify-center bg-on-surface text-surface font-mono text-xs font-bold shrink-0">2</span>
                        <span>Compará <strong>listas de precios</strong> públicas actualizadas.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-6 w-6 items-center justify-center bg-secondary text-on-secondary font-mono text-xs font-bold shrink-0">3</span>
                        <span>Contactá por <strong>WhatsApp</strong> y cerrá la compra directo con la tienda.</span>
                    </li>
                </ol>
                <p class="mt-auto pt-4 border-t border-outline-variant font-mono text-[11px] text-on-surface-variant">
                    * ZonaCompras no vende, no cobra ni envía productos. Las transacciones son entre comprador y comercio.
                </p>
            </div>
        </div>
    </section>

    {{-- Enfoque Regional + Sello de Confianza --}}
    <section class="border-b border-outline-variant bg-surface py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-7 bg-surface border border-outline-variant p-8 flex flex-col justify-between gap-6">
                <div>
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary">ALCANCE REGIONAL</span>
                    <h3 class="font-headline text-2xl font-bold text-on-surface mt-1">Compromiso con Encarnación y la frontera</h3>
                    <p class="mt-3 font-body text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        Potenciamos el comercio de <strong class="text-on-surface">Encarnación</strong> y el sur del país, conectándolo también con el público de <strong class="text-on-surface">Argentina</strong>. Somos ciudad de frontera y aprovechamos esa ventaja para atraer más clientes a los negocios locales.
                    </p>
                </div>

                <div class="grid sm:grid-cols-3 border-t border-l border-outline-variant">
                    <div class="p-4 border-r border-b border-outline-variant bg-surface-container-low">
                        <p class="font-display text-2xl font-bold text-on-surface">+7</p>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant mt-1">Zonas cubiertas</p>
                    </div>
                    <div class="p-4 border-r border-b border-outline-variant bg-surface-container-low">
                        <p class="font-display text-2xl font-bold text-primary">100%</p>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant mt-1">Negocios locales</p>
                    </div>
                    <div class="p-4 border-r border-b border-outline-variant bg-surface-container-low">
                        <p class="font-display text-2xl font-bold text-secondary">Frontera</p>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-on-surface-variant mt-1">Encarnación + AR</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 bg-surface-container-low border border-outline-variant p-8 flex flex-col justify-between gap-6">
                <div>
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-secondary">VERIFICACIÓN</span>
                    <h3 class="font-headline text-2xl font-bold text-on-surface mt-1">Sello de confianza</h3>
                    <ul class="mt-4 space-y-3 text-sm text-on-surface">
                        <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 bg-primary shrink-0"></span>Solo comercios <strong>habilitados para vender en Encarnación</strong>.</li>
                        <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 bg-primary shrink-0"></span>Perfiles revisados y <strong>aprobados</strong> por ZonaCompras.</li>
                        <li class="flex items-start gap-3"><span class="mt-1.5 h-2 w-2 bg-primary shrink-0"></span>Datos de contacto oficiales y públicos.</li>
                    </ul>
                </div>
                <a href="{{ route('privacy') }}" class="font-label text-xs font-semibold text-primary hover:underline underline-offset-4 uppercase tracking-wider">
                    Leer Política de Privacidad →
                </a>
            </div>
        </div>
    </section>

    {{-- CTA Comercios --}}
    <section class="border-b border-outline-variant bg-inverse-surface text-inverse-on-surface py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-8">
                <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-secondary-container">PARA COMERCIOS</span>
                <h3 class="font-display text-2xl sm:text-4xl font-bold text-white mt-2">¿Tenés un negocio y querés sumarte?</h3>
                <p class="mt-3 font-body text-sm sm:text-base text-surface-container-highest max-w-2xl">
                    Registrate, validá tu email, cargá los datos de tu tienda y obtendrás tu perfil público con lista de precios y contacto directo por WhatsApp.
                </p>
            </div>
            <div class="md:col-span-4 flex md:justify-end">
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-7 py-3.5 bg-primary hover:bg-primary-container text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                    Registrar mi tienda gratis →
                </a>
            </div>
        </div>
    </section>

    {{-- Testimonios --}}
    <section class="bg-surface py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="border-b border-outline-variant pb-4 mb-8">
                <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary">COMUNIDAD</span>
                <h3 class="font-headline text-2xl md:text-3xl font-bold text-on-surface mt-1">Lo que dicen de nosotros</h3>
            </div>
            <div class="grid md:grid-cols-3 border-t border-l border-outline-variant">
                <figure class="bg-surface border-r border-b border-outline-variant p-6 flex flex-col justify-between gap-6">
                    <blockquote class="font-body text-sm sm:text-base text-on-surface leading-relaxed">“Subimos nuestra lista y en dos días nos contactaron clientes que no nos conocían.”</blockquote>
                    <figcaption class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">Velvet Perfumería · Zona Alta</figcaption>
                </figure>
                <figure class="bg-surface border-r border-b border-outline-variant p-6 flex flex-col justify-between gap-6">
                    <blockquote class="font-body text-sm sm:text-base text-on-surface leading-relaxed">“Ideal para argentinos que cruzan a comprar. Todo está claro y actualizado.”</blockquote>
                    <figcaption class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">Cliente visitante · Posadas (AR)</figcaption>
                </figure>
                <figure class="bg-surface border-r border-b border-outline-variant p-6 flex flex-col justify-between gap-6">
                    <blockquote class="font-body text-sm sm:text-base text-on-surface leading-relaxed">“Nos destacaron en portada y aumentó el tráfico al WhatsApp.”</blockquote>
                    <figcaption class="font-mono text-[11px] uppercase tracking-wider text-on-surface-variant">El Almacén del Chef · Encarnación</figcaption>
                </figure>
            </div>
        </div>
    </section>
</div>
