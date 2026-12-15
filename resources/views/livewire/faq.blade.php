<div class="bg-surface text-on-surface min-h-screen">
    @section('meta_title', 'Preguntas Frecuentes (FAQ) | ' . ($globalSettings['site_name'] ?? 'ZonaCompras'))
    @section('meta_description', 'Resolvé todas tus dudas sobre cómo comprar, vender y comparar precios en ZonaCompras.')

    @push('head')
    <style>
        .accordion[open] summary .icon { transform: rotate(180deg); }
        summary::-webkit-details-marker { display: none; }
    </style>
    @endpush

    {{-- Header --}}
    <section class="border-b border-outline-variant bg-surface py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary block mb-2">CENTRO DE AYUDA</span>
            <h1 class="font-display text-3xl sm:text-5xl font-bold text-on-surface tracking-tight">Preguntas Frecuentes</h1>
            <p class="mt-4 font-body text-base sm:text-lg text-on-surface-variant leading-relaxed">
                ZonaCompras es un <strong class="text-on-surface">directorio digital y comparador de precios</strong> que conecta a compradores con comercios de Encarnación y la región. Explorá tiendas, compará listas de precios y contactá directo por <strong class="text-on-surface">WhatsApp</strong>.
            </p>
        </div>
    </section>

    {{-- FAQ List --}}
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="divide-y divide-outline-variant border border-outline-variant">
            @php
                $faqs = [
                    [
                        'q' => '¿Qué es ZonaCompras?',
                        'a' => 'ZonaCompras es un <strong>directorio digital y comparador de precios</strong> que conecta a los compradores con los comercios de Encarnación y el sur del país.',
                    ],
                    [
                        'q' => '¿ZonaCompras vende productos directamente?',
                        'a' => 'No. <strong>ZonaCompras no vende productos ni servicios</strong>, no realiza cobros ni entregas. Mostramos información de negocios seleccionados para que puedas conocer sus productos y precios.',
                    ],
                    [
                        'q' => '¿Cómo hago una compra?',
                        'a' => 'Cuando encuentres un producto o negocio de interés, hacé clic en el botón de <strong>WhatsApp</strong> o el medio de contacto publicado, y hablás directamente con la tienda.',
                    ],
                    [
                        'q' => '¿Quién se encarga de los pagos y envíos?',
                        'a' => 'Los <strong>pagos y envíos</strong> se gestionan directamente con el comercio. ZonaCompras no interviene en las transacciones.',
                    ],
                    [
                        'q' => '¿Por qué es un comparador de precios?',
                        'a' => 'Porque cada comercio puede <strong>subir su lista de precios</strong> y los usuarios pueden comparar fácilmente entre diferentes tiendas antes de decidir dónde comprar.',
                    ],
                    [
                        'q' => '¿Cómo agrego una tienda?',
                        'a' => 'Si sos propietario/a de una tienda, primero debés <strong>registrarte</strong> en la plataforma. Luego podrás <strong>cargar los datos de tu tienda</strong>. Un administrador de ZonaCompras <strong>revisará y aprobará</strong> tu solicitud siempre que el negocio esté habilitado para vender en Encarnación.',
                    ],
                ];
            @endphp

            @foreach($faqs as $idx => $faq)
                <details class="accordion group bg-surface open:bg-surface-container-low transition-colors">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-6">
                        <div class="flex items-center gap-4">
                            <span class="font-mono text-xs font-bold text-primary">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="font-title text-base sm:text-lg font-semibold text-on-surface">{{ $faq['q'] }}</h3>
                        </div>
                        <div class="icon transition-transform duration-200 w-8 h-8 border border-outline-variant bg-surface flex items-center justify-center shrink-0">
                            <svg class="h-4 w-4 text-on-surface" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </summary>
                    <div class="px-6 pb-6 pt-2 pl-16 font-body text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        {!! $faq['a'] !!}
                    </div>
                </details>
            @endforeach
        </div>

        {{-- Support CTA --}}
        <div id="contacto" class="mt-12 bg-inverse-surface text-inverse-on-surface border border-inverse-surface p-8 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-secondary-container">SOPORTE DIRECTO</span>
                <h4 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">¿Tenés otra pregunta?</h4>
                <p class="font-body text-sm text-surface-container-highest mt-1">Escribinos por WhatsApp y te respondemos a la brevedad.</p>
            </div>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $globalSettings['contact_whatsapp'] ?? $globalSettings['whatsapp'] ?? '595981762444') }}"
               target="_blank"
               class="inline-flex items-center gap-2.5 px-6 py-3 bg-secondary hover:bg-on-secondary-container text-on-secondary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors shrink-0">
                <span>WhatsApp de Soporte →</span>
            </a>
        </div>
    </section>
</div>
