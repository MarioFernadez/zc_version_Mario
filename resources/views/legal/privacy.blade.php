<x-guest-layout>
    @section('meta_title', 'Política de Privacidad — ZonaCompras (Soteweb)')
    @section('meta_description', 'Política de Privacidad oficial de ZonaCompras (Soteweb - Paraguay). Conoce qué datos recopilamos, cómo los protegemos y cómo ejercer tus derechos.')

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="border-b border-outline-variant pb-8 mb-8">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-primary font-bold mb-3">
                Documento Legal · Cumplimiento Paraguay & Google Play
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-on-surface tracking-tight">
                Política de Privacidad
            </h1>
            <p class="mt-3 text-sm text-on-surface-variant font-mono">
                Titular: <strong>ZonaCompras / Soteweb (Paraguay)</strong> · Sitio web: <a href="https://zc.soteweb.com" class="underline text-primary">https://zc.soteweb.com</a> · Última actualización: {{ now()->format('d/m/Y') }}
            </p>
        </div>

        <div class="space-y-8 text-on-surface leading-relaxed text-sm sm:text-base">
            <div class="bg-surface-container-low border border-outline-variant p-6">
                <p>
                    En <strong>ZonaCompras</strong>, plataforma operada por <strong>Soteweb</strong> en la República del Paraguay, respetamos y protegemos la privacidad de nuestros usuarios, compradores y comercios registrados. Esta Política de Privacidad explica de forma transparente qué datos personales recopilamos en nuestro sitio web y nuestra aplicación móvil Android (<code>com.soteweb.zonacompras</code>), con qué finalidad los utilizamos y cómo puedes gestionarlos o eliminarlos.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">1. Datos Personales que Recopilamos</h2>
                <p class="mb-3">Dependiendo de tu uso de la plataforma (visitante, usuario registrado o titular de tienda), podemos recopilar:</p>
                <ul class="list-disc pl-6 space-y-2 text-on-surface-variant">
                    <li><strong>Datos de cuenta e identidad:</strong> Nombre y apellido, dirección de correo electrónico y contraseña almacenada de forma cifrada (hash bcrypt).</li>
                    <li><strong>Datos de contacto y ubicación comercial (para comercios y pedidos):</strong> Número de teléfono / WhatsApp, dirección física, ciudad/zona y coordenadas o enlace de mapa proporcionados voluntariamente.</li>
                    <li><strong>Historial de actividad y pedidos/consultas:</strong> Productos guardados en favoritos, consultas o pedidos gestionados a través de la plataforma, y solicitudes de suscripción para comercios.</li>
                    <li><strong>Datos técnicos y de seguridad:</strong> Dirección IP, tipo de dispositivo/navegador, tokens de sesión y registros mínimos de acceso para prevenir abusos y garantizar la disponibilidad del servicio.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">2. Finalidad del Tratamiento de Datos</h2>
                <ul class="list-disc pl-6 space-y-2 text-on-surface-variant">
                    <li>Crear, autenticar y administrar tu cuenta en la web y en la aplicación móvil en tiempo real.</li>
                    <li>Mostrar catálogos actualizados, comparar precios en Guaraníes (PYG) y facilitar el contacto directo con comercios verificados.</li>
                    <li>Gestionar pedidos, envíos, soporte al cliente y solicitudes de suscripción comercial.</li>
                    <li>Enviar comunicaciones transaccionales estrictamente necesarias (verificación de correo, restablecimiento de contraseña y alertas de cuenta).</li>
                    <li>Cumplir con obligaciones legales y fiscales aplicables en la República del Paraguay.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">3. Compartición de Datos con Terceros</h2>
                <p class="text-on-surface-variant">
                    <strong>No vendemos ni alquilamos tus datos personales a terceros.</strong> Únicamente compartimos información cuando es estrictamente necesario para operar el servicio (por ejemplo, proveedores de infraestructura segura, envío de correos transaccionales o cuando decides voluntariamente contactar a una tienda externa vía WhatsApp o abrir una ubicación en Google Maps) o ante requerimiento legal de autoridad competente en Paraguay.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">4. Seguridad y Conservación de los Datos</h2>
                <p class="text-on-surface-variant">
                    Toda la comunicación entre la aplicación móvil, el navegador y nuestros servidores viaja cifrada mediante <strong>HTTPS / TLS</strong>. Las contraseñas nunca se almacenan en texto plano y los tokens de acceso móvil utilizan autenticación segura (Laravel Sanctum). Conservamos tus datos únicamente mientras tu cuenta permanezca activa o durante el plazo exigido por normativa legal/fiscal vigente.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">5. Tus Derechos y Eliminación de Cuenta</h2>
                <p class="text-on-surface-variant mb-4">
                    Tienes derecho a acceder, rectificar y solicitar la eliminación definitiva de tu cuenta y tus datos personales en cualquier momento, tanto desde tu perfil dentro de la aplicación como mediante nuestra página pública de eliminación de cuenta:
                </p>
                <a href="{{ route('legal.account-deletion') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-primary text-on-primary font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                    Cómo eliminar mi cuenta y datos →
                </a>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">6. Privacidad de Menores</h2>
                <p class="text-on-surface-variant">
                    ZonaCompras está dirigida a público general mayor de 13 años (y mayores de 18 años para el registro de comercios y transacciones comerciales). No recopilamos intencionalmente datos personales de menores de 13 años.
                </p>
            </div>

            <div class="border-t border-outline-variant pt-6">
                <h2 class="font-display text-xl font-bold text-on-surface mb-3">7. Contacto del Responsable</h2>
                <p class="text-on-surface-variant">
                    Si tienes preguntas sobre esta Política de Privacidad o deseas ejercer tus derechos sobre tus datos personales, contáctanos en:
                </p>
                <ul class="mt-3 space-y-1 font-mono text-sm text-on-surface">
                    <li><strong>Responsable:</strong> Soteweb — ZonaCompras (Encarnación, Paraguay)</li>
                    <li><strong>Correo electrónico:</strong> <a href="mailto:{{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}" class="underline text-primary">{{ $globalSettings['site_email'] ?? 'soporte@soteweb.com' }}</a></li>
                    <li><strong>WhatsApp de soporte:</strong> <a href="https://wa.me/{{ preg_replace('/\D/', '', $globalSettings['contact_whatsapp'] ?? '595981762444') }}" target="_blank" rel="noopener noreferrer" class="underline text-primary">{{ $globalSettings['contact_whatsapp'] ?? '+595 981 762 444' }}</a></li>
                </ul>
            </div>
        </div>
    </section>
</x-guest-layout>
