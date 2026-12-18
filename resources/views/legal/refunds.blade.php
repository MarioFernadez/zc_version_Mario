<x-guest-layout>
    @section('meta_title', 'Política de Devoluciones y Cancelaciones — ZonaCompras')
    @section('meta_description', 'Reglas claras sobre devoluciones, garantías, cancelaciones y reembolsos en ZonaCompras Paraguay.')

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="border-b border-outline-variant pb-8 mb-8">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-primary font-bold mb-3">
                Transparencia Comercial · Paraguay
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-on-surface tracking-tight">
                Política de Devoluciones y Cancelaciones
            </h1>
            <p class="mt-3 text-sm text-on-surface-variant font-mono">
                Titular: <strong>Soteweb — ZonaCompras (Encarnación, Paraguay)</strong> · Última actualización: {{ now()->format('d/m/Y') }}
            </p>
        </div>

        <div class="space-y-8 text-on-surface leading-relaxed text-sm sm:text-base">
            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">1. Compras de Productos a Comercios Publicados</h2>
                <p class="text-on-surface-variant mb-3">
                    ZonaCompras funciona como directorio y comparador de precios donde la compra se acuerda y concreta directamente con cada tienda adherida (por WhatsApp o en su local físico).
                </p>
                <ul class="list-disc pl-6 space-y-2 text-on-surface-variant">
                    <li>Los cambios, garantías, entregas y devoluciones de productos adquiridos corresponden directamente al comercio vendedor, conforme a su factura/comprobante y la Ley N.º 1334/98 de Defensa del Consumidor del Paraguay.</li>
                    <li>Recomendamos siempre solicitar comprobante legal al comercio al momento de abonar tu compra.</li>
                    <li>Si un comercio publicado incumple de forma reiterada o incurre en publicidad engañosa, puedes reportarlo a nuestro soporte para su revisión y eventual suspensión.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">2. Planes y Suscripciones Comerciales (Tiendas)</h2>
                <ul class="list-disc pl-6 space-y-2 text-on-surface-variant">
                    <li><strong>Sin renovaciones ocultas:</strong> Los planes mensuales de ZonaCompras se activan únicamente mediante solicitud explícita y comprobante verificado. No realizamos débitos automáticos sin tu consentimiento.</li>
                    <li><strong>Cancelación:</strong> Puedes dejar de renovar tu plan en cualquier momento sin penalizaciones; tu tienda permanecerá activa hasta finalizar el período ya abonado.</li>
                    <li><strong>Reembolsos:</strong> Si abonaste un plan por error duplicado o si la solicitud fue rechazada por nuestro equipo administrativo antes de activarse, puedes solicitar la devolución íntegra del importe dentro de los <strong>7 días hábiles</strong> escribiendo a nuestro canal oficial de soporte con tu comprobante.</li>
                </ul>
            </div>

            <div class="border-t border-outline-variant pt-6">
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">3. Canal de Atención para Reembolsos o Reclamos</h2>
                <ul class="mt-2 space-y-1 font-mono text-sm text-on-surface">
                    <li><strong>Correo:</strong> <a href="mailto:{{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}" class="underline text-primary">{{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}</a></li>
                    <li><strong>WhatsApp:</strong> <a href="https://wa.me/{{ preg_replace('/\D/', '', $globalSettings['contact_whatsapp'] ?? '595981762444') }}" target="_blank" rel="noopener noreferrer" class="underline text-primary">{{ $globalSettings['contact_whatsapp'] ?? '+595 981 762 444' }}</a></li>
                </ul>
            </div>
        </div>
    </section>
</x-guest-layout>
