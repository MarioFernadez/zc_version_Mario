<x-guest-layout>
    @section('meta_title', 'Eliminar Cuenta y Datos — ZonaCompras (Soteweb)')
    @section('meta_description', 'Instrucciones paso a paso para eliminar definitivamente tu cuenta y todos tus datos personales en ZonaCompras.')

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="border-b border-outline-variant pb-8 mb-8">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-primary font-bold mb-3">
                Control de Datos Personales · ZonaCompras (Soteweb)
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-on-surface tracking-tight">
                Eliminación de Cuenta y Datos Personales
            </h1>
            <p class="mt-3 text-sm text-on-surface-variant">
                En <strong>ZonaCompras</strong> puedes eliminar tu cuenta de forma inmediata y definitiva desde la aplicación móvil o desde la web, sin intermediarios.
            </p>
        </div>

        <div class="space-y-8 text-on-surface leading-relaxed text-sm sm:text-base">
            <div class="bg-surface-container-low border border-outline-variant p-6">
                <h2 class="font-display text-lg font-bold text-on-surface mb-4">
                    Opción 1: Eliminación inmediata desde tu Perfil (Recomendada)
                </h2>
                <ol class="list-decimal pl-6 space-y-3 text-on-surface-variant">
                    <li>Inicia sesión en tu cuenta de ZonaCompras (en la app Android o en <a href="https://zc.soteweb.com/login" class="underline text-primary">https://zc.soteweb.com/login</a>).</li>
                    <li>Abre el menú superior de usuario y selecciona <strong>Mi Perfil</strong> (<code>/user/profile</code>).</li>
                    <li>Desplázate hasta la sección <strong>Eliminar Cuenta Definitivamente</strong>.</li>
                    <li>Ingresa tu <strong>contraseña actual</strong> para confirmar tu identidad y presiona el botón <strong>Eliminar mi cuenta</strong>.</li>
                    <li>Tu sesión se cerrará automáticamente y tu cuenta quedará eliminada de inmediato.</li>
                </ol>

                <div class="mt-6 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('profile.show') }}#eliminar-cuenta" class="inline-flex items-center gap-2 px-5 py-3 bg-red-600 text-white font-label text-xs font-semibold uppercase tracking-wider hover:bg-red-700 transition-colors">
                            Ir a eliminar mi cuenta ahora
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-primary text-on-primary font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                            Iniciar sesión para eliminar mi cuenta
                        </a>
                    @endauth
                </div>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">
                    ¿Qué datos se eliminan y qué se conserva?
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border border-outline-variant p-5 bg-surface">
                        <h3 class="font-mono text-xs font-bold uppercase tracking-wider text-red-600 mb-2">
                            Se eliminan definitivamente
                        </h3>
                        <ul class="list-disc pl-5 space-y-1.5 text-sm text-on-surface-variant">
                            <li>Nombre, correo electrónico y credenciales de acceso.</li>
                            <li>Foto de perfil y sesiones / tokens móviles activos.</li>
                            <li>Tiendas asociadas al titular, sus logotipos, listas de precios, contactos y ubicaciones.</li>
                        </ul>
                    </div>
                    <div class="border border-outline-variant p-5 bg-surface">
                        <h3 class="font-mono text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
                            Datos anonimizados o legales
                        </h3>
                        <ul class="list-disc pl-5 space-y-1.5 text-sm text-on-surface-variant">
                            <li>Registros técnicos de auditoría quedan desvinculados de tu usuario (<code>user_id = null</code>).</li>
                            <li>En caso de comprobantes fiscales emitidos (DNIT/Paraguay), se conservan solo por el plazo legal obligatorio.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="border-t border-outline-variant pt-6">
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">
                    Opción 2: Solicitud asistida por Soporte
                </h2>
                <p class="text-on-surface-variant">
                    Si no recuerdas tu contraseña o no puedes acceder a tu cuenta, solicita la eliminación enviando un correo desde tu dirección registrada a
                    <a href="mailto:{{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}?subject=Solicitud%20de%20eliminaci%C3%B3n%20de%20cuenta%20ZonaCompras" class="underline text-primary font-semibold">
                        {{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}
                    </a>
                    con el asunto <strong>"Solicitud de eliminación de cuenta ZonaCompras"</strong>. Procesaremos la baja en un plazo máximo de 72 horas hábiles.
                </p>
                <p class="mt-4 text-xs text-on-surface-variant">
                    Consulta también nuestra <a href="{{ route('legal.privacy') }}" class="underline text-primary">Política de Privacidad</a>.
                </p>
            </div>
        </div>
    </section>
</x-guest-layout>
