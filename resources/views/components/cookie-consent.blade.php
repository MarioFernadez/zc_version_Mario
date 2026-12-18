{{-- Aviso discreto de Cookies: queda SIEMPRE por encima de la barra inferior móvil --}}
<div
    x-data="{
        show: false,
        init() { if (!localStorage.getItem('zc_cookies_accepted_v1')) { this.show = true; } },
        accept() { localStorage.setItem('zc_cookies_accepted_v1', '1'); this.show = false; }
    }"
    x-show="show"
    x-cloak
    role="region"
    aria-label="Aviso de cookies"
    style="bottom: calc(4.75rem + env(safe-area-inset-bottom, 0px));"
    class="fixed lg:!bottom-4 inset-x-3 sm:inset-x-auto sm:right-4 sm:max-w-md z-[60] bg-inverse-surface text-inverse-on-surface shadow-2xl px-4 py-3 rounded-xl sm:rounded-none"
>
    <div class="flex items-center gap-3">
        <p class="font-body text-[11px] sm:text-xs text-inverse-on-surface/90 leading-snug flex-1">
            Solo usamos cookies esenciales de sesión y seguridad.
            <a href="{{ route('legal.cookies') }}" class="underline text-primary-container font-semibold">Más info</a>
        </p>
        <button type="button" @click="accept()"
                class="shrink-0 px-4 py-2 bg-primary hover:bg-primary-container text-on-primary font-label text-xs font-bold uppercase tracking-wider rounded-lg sm:rounded-none transition-colors">
            Aceptar
        </button>
    </div>
</div>
