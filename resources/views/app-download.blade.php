<x-guest-layout>
    @section('meta_title', 'Descargar App Android — ZonaCompras')
    @section('meta_description', 'Instala la aplicación oficial de ZonaCompras en tu teléfono Android para comparar precios en Guaraníes con mayor rapidez y comodidad.')

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        {{-- Hero Card --}}
        <div class="bg-inverse-surface text-inverse-on-surface border border-outline p-6 sm:p-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8">
                <div class="space-y-4 max-w-xl">
                    <span class="inline-flex items-center gap-2 font-mono text-[11px] uppercase tracking-widest text-primary-container font-bold">
                        <span class="h-2 w-2 bg-primary-container inline-block"></span>
                        App Oficial Android · Versión {{ $apkVersion }}
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">
                        Lleva ZonaCompras en tu teléfono
                    </h1>
                    <p class="font-body text-sm sm:text-base text-surface-container-highest leading-relaxed">
                        Instala nuestra aplicación Android para buscar productos, comparar precios en Guaraníes en tiempo real y contactar tiendas por WhatsApp con un solo toque y mayor comodidad.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        @if($apkAvailable)
                            <a href="{{ route('app.download.apk') }}"
                               class="inline-flex items-center gap-2.5 px-6 py-3.5 bg-primary text-on-primary font-label text-xs font-bold uppercase tracking-wider hover:bg-primary-container transition-colors">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3" />
                                </svg>
                                <span>Descargar APK ({{ $apkSizeMb }} MB)</span>
                            </a>
                        @else
                            <span class="inline-flex items-center px-5 py-3 bg-surface-container-highest/20 text-surface-container-highest font-mono text-xs uppercase tracking-wider">
                                APK en preparación — vuelve pronto
                            </span>
                        @endif

                        <a href="{{ route('home') }}"
                           class="inline-flex items-center px-5 py-3.5 border border-outline text-inverse-on-surface font-label text-xs font-semibold uppercase tracking-wider hover:border-inverse-on-surface transition-colors">
                            Seguir en la web
                        </a>
                    </div>

                    @if($apkAvailable)
                        <p class="font-mono text-[11px] text-surface-container-highest/80">
                            Compatible con Android 7.0 a Android 16 · Actualizado: {{ $apkUpdatedAt }} · Archivo oficial <code>ZonaCompras.apk</code>
                        </p>
                    @endif
                </div>

                {{-- Android Phone Visual Badge --}}
                <div class="shrink-0 hidden md:flex flex-col items-center justify-center border border-outline/60 bg-surface/5 px-8 py-6 text-center">
                    <svg class="h-14 w-14 text-primary-container mb-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.6 9.48l1.84-3.18c.16-.31.04-.69-.26-.85-.29-.15-.65-.06-.83.22l-1.88 3.24a11.463 11.463 0 00-8.94 0L5.65 5.67c-.19-.28-.54-.37-.83-.22-.3.16-.42.54-.26.85l1.84 3.18C4.8 10.85 3.5 12.62 3.5 14.5h17c0-1.88-1.3-3.65-2.9-5.02zM9 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zm6 0a.75.75 0 110-1.5.75.75 0 010 1.5zM5 16v4.5A1.5 1.5 0 006.5 22h11a1.5 1.5 0 001.5-1.5V16H5z"/>
                    </svg>
                    <span class="font-mono text-xs uppercase tracking-wider font-bold">Android APK</span>
                    <span class="font-mono text-[11px] text-surface-container-highest mt-1">100% Gratis</span>
                </div>
            </div>
        </div>

        {{-- 3 Simple Steps to Install --}}
        <div class="mt-10">
            <h2 class="font-display text-xl sm:text-2xl font-bold text-on-surface mb-6">
                Cómo instalarla en 3 pasos simples
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-surface-container-low border border-outline-variant p-6">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-primary">Paso 01</span>
                    <h3 class="font-display text-base font-bold text-on-surface mt-2">Descarga el archivo</h3>
                    <p class="font-body text-sm text-on-surface-variant mt-2 leading-relaxed">
                        Toca el botón <strong>Descargar APK</strong> de arriba y espera unos segundos a que baje <code>ZonaCompras.apk</code>.
                    </p>
                </div>

                <div class="bg-surface-container-low border border-outline-variant p-6">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-primary">Paso 02</span>
                    <h3 class="font-display text-base font-bold text-on-surface mt-2">Permite la instalación</h3>
                    <p class="font-body text-sm text-on-surface-variant mt-2 leading-relaxed">
                        Abre el archivo descargado. Si Android te avisa, selecciona <strong>Configuración → Permitir desde esta fuente</strong>.
                    </p>
                </div>

                <div class="bg-surface-container-low border border-outline-variant p-6">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-primary">Paso 03</span>
                    <h3 class="font-display text-base font-bold text-on-surface mt-2">¡Listo para usar!</h3>
                    <p class="font-body text-sm text-on-surface-variant mt-2 leading-relaxed">
                        Presiona <strong>Instalar</strong> y abre ZonaCompras desde tu pantalla de inicio con los precios actualizados al instante.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
