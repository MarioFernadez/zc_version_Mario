<x-guest-layout>
    @section('meta_title', 'Política de Cookies — ZonaCompras')
    @section('meta_description', 'Detalle de las cookies y almacenamiento local utilizados por ZonaCompras para funcionar de forma segura.')

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="border-b border-outline-variant pb-8 mb-8">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-primary font-bold mb-3">
                Privacidad y Transparencia
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-on-surface tracking-tight">
                Política de Cookies y Almacenamiento Local
            </h1>
            <p class="mt-3 text-sm text-on-surface-variant font-mono">
                Última actualización: {{ now()->format('d/m/Y') }}
            </p>
        </div>

        <div class="space-y-8 text-on-surface leading-relaxed text-sm sm:text-base">
            <div class="bg-surface-container-low border border-outline-variant p-6">
                <p>
                    En <strong>ZonaCompras</strong> utilizamos únicamente cookies técnicas estrictamente necesarias y almacenamiento local del navegador para que la plataforma y la aplicación funcionen de forma segura. <strong>No utilizamos cookies de publicidad ni rastreadores de terceros para vender tu perfil.</strong>
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">1. ¿Qué cookies y datos locales utilizamos?</h2>
                <ul class="list-disc pl-6 space-y-2 text-on-surface-variant">
                    <li><strong>Cookie de sesión (<code>zonacompras_session</code> / <code>laravel_session</code>):</strong> Mantiene tu sesión iniciada de forma segura mientras navegas y recuerda tus favoritos temporales si aún no iniciaste sesión.</li>
                    <li><strong>Token de seguridad CSRF (<code>XSRF-TOKEN</code>):</strong> Protege los formularios contra envíos maliciosos externos.</li>
                    <li><strong>Almacenamiento local (<code>localStorage</code>):</strong> Guarda tus últimas búsquedas recientes en el dispositivo, tu aceptación del aviso de cookies y, si cerraste el banner de descarga de la app, recuerda tu preferencia por 7 días.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">2. Cómo gestionar o desactivar las cookies</h2>
                <p class="text-on-surface-variant">
                    Puedes bloquear o eliminar las cookies en cualquier momento desde la configuración de tu navegador (Chrome, Safari, Firefox o Edge). Ten en cuenta que deshabilitar las cookies técnicas esenciales impedirá iniciar sesión en tu cuenta comercial o conservar tus favoritos temporales.
                </p>
            </div>
        </div>
    </section>
</x-guest-layout>
