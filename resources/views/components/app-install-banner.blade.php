{{-- Banner promocional para instalar la App Android (se oculta automáticamente si ya estás dentro de la App Capacitor) --}}
<div
    x-data="{
        visible: false,
        init() {
            const isInsideApp = !!(window.Capacitor && typeof window.Capacitor.isNativePlatform === 'function' && window.Capacitor.isNativePlatform());
            const dismissedUntil = parseInt(localStorage.getItem('zc_app_banner_dismissed_until') || '0', 10);
            if (!isInsideApp && Date.now() > dismissedUntil) {
                this.visible = true;
            }
        },
        dismiss() {
            this.visible = false;
            // No volver a molestar por 7 días
            localStorage.setItem('zc_app_banner_dismissed_until', String(Date.now() + 7 * 24 * 60 * 60 * 1000));
        }
    }"
    x-show="visible"
    x-cloak
    class="lg:hidden bg-surface-container-low border-t border-outline-variant"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-surface border border-on-surface p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 relative">
            <button type="button"
                    @click="dismiss()"
                    aria-label="Cerrar aviso de aplicación"
                    class="absolute top-3 right-3 text-on-surface-variant hover:text-on-surface transition-colors p-1">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="flex items-start gap-4 pr-6">
                <div class="h-11 w-11 shrink-0 bg-inverse-surface text-primary-container flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-primary">
                        App Android Disponible
                    </span>
                    <h3 class="font-display text-base sm:text-lg font-bold text-on-surface leading-snug mt-0.5">
                        ¿Quieres instalar ZonaCompras en tu teléfono para más comodidad?
                    </h3>
                    <p class="font-body text-xs sm:text-sm text-on-surface-variant mt-1">
                        Accede más rápido a las ofertas y compara precios en Guaraníes directo desde tu pantalla de inicio.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('app.download.apk') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-on-primary font-label text-xs font-bold uppercase tracking-wider hover:bg-primary-container transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3" />
                    </svg>
                    <span>Instalar App (APK)</span>
                </a>
                <a href="{{ route('app.download') }}"
                   class="inline-flex items-center px-4 py-2.5 border border-outline-variant text-on-surface font-label text-xs font-semibold uppercase tracking-wider hover:border-on-surface transition-colors">
                    Cómo instalar
                </a>
            </div>
        </div>
    </div>
</div>
