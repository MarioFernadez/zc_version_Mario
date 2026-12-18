<x-guest-layout>
    @section('meta_title', 'Términos y Condiciones de Servicio — ZonaCompras (Soteweb)')
    @section('meta_description', 'Condiciones generales de uso de ZonaCompras (web y aplicación móvil Android) en la República del Paraguay.')

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="border-b border-outline-variant pb-8 mb-8">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-primary font-bold mb-3">
                Documento Legal · Condiciones de Uso
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-on-surface tracking-tight">
                Términos y Condiciones de Servicio
            </h1>
            <p class="mt-3 text-sm text-on-surface-variant font-mono">
                Titular: <strong>Soteweb — ZonaCompras (Encarnación, Paraguay)</strong> · Última actualización: {{ now()->format('d/m/Y') }}
            </p>
        </div>

        <div class="space-y-8 text-on-surface leading-relaxed text-sm sm:text-base">
            <div class="bg-surface-container-low border border-outline-variant p-6">
                <p>
                    Al acceder o utilizar el sitio web <strong>ZonaCompras</strong> o su aplicación móvil Android (<code>com.soteweb.zonacompras</code>), aceptas estos Términos y Condiciones de Servicio. Si no estás de acuerdo con alguno de ellos, te solicitamos no utilizar la plataforma.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">1. Naturaleza del Servicio</h2>
                <p class="text-on-surface-variant">
                    <strong>ZonaCompras</strong> es un directorio comercial y comparador de precios en Guaraníes (PYG) que conecta a compradores con comercios independientes en Paraguay. Salvo que se indique expresamente lo contrario, ZonaCompras no fabrica, almacena ni vende directamente los productos publicados por cada tienda registrada.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">2. Cuentas de Comercios y Usuarios</h2>
                <ul class="list-disc pl-6 space-y-2 text-on-surface-variant">
                    <li>El registro de comercios está destinado a personas mayores de 18 años o representantes legales autorizados.</li>
                    <li>Cada comercio es responsable de la veracidad de sus precios en Guaraníes, disponibilidad (stock), imágenes, promociones y atención al cliente.</li>
                    <li>Está prohibido publicar productos ilegales, falsificados, contenido engañoso o material que infrinja derechos de propiedad intelectual de terceros.</li>
                    <li>ZonaCompras se reserva el derecho de suspender o dar de baja comercios que incumplan estas normas o reciban reportes verificados de fraude.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">3. Precios, Suscripciones y Transparencia</h2>
                <p class="text-on-surface-variant">
                    Todos los costos de planes comerciales o espacios publicitarios ofrecidos por ZonaCompras se muestran de forma clara y previa en Guaraníes, sin cargos ocultos ni renovaciones automáticas sin autorización del titular. Para conocer las reglas sobre cancelaciones y reembolsos, consulta nuestra <a href="{{ route('legal.refunds') }}" class="underline text-primary">Política de Devoluciones y Cancelaciones</a>.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">4. Propiedad Intelectual</h2>
                <p class="text-on-surface-variant">
                    La marca, diseño, código fuente y logotipos de ZonaCompras pertenecen a Soteweb. Las marcas comerciales y fotografías cargadas por cada tienda pertenecen a sus respectivos titulares o licenciantes.
                </p>
            </div>

            <div class="border-t border-outline-variant pt-6">
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">5. Contacto y Legislación Aplicable</h2>
                <p class="text-on-surface-variant">
                    Estos términos se rigen por las leyes vigentes de la República del Paraguay. Para consultas o reclamos:
                </p>
                <ul class="mt-3 space-y-1 font-mono text-sm text-on-surface">
                    <li><strong>Responsable:</strong> Soteweb — ZonaCompras (Encarnación, Itapúa, Paraguay)</li>
                    <li><strong>Correo:</strong> <a href="mailto:{{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}" class="underline text-primary">{{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}</a></li>
                    <li><strong>WhatsApp:</strong> <a href="https://wa.me/{{ preg_replace('/\D/', '', $globalSettings['contact_whatsapp'] ?? '595981762444') }}" target="_blank" rel="noopener noreferrer" class="underline text-primary">{{ $globalSettings['contact_whatsapp'] ?? '+595 981 762 444' }}</a></li>
                </ul>
            </div>
        </div>
    </section>
</x-guest-layout>
