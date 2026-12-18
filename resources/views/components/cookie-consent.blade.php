{{-- Aviso discreto de Cookies (no bloquea navegación, sin trucos oscuros y compatible con barra inferior móvil) --}}
<div
    x-data="{
        show: false,
        init() {
            if (!localStorage.getItem('zc_cookies_accepted_v1')) {
                this.show = true;
            }
        },
        accept() {
            localStorage.setItem('zc_cookies_accepted_v1', '1');
            this.show = false;
        }
    }"
    x-show="show"
    x-cloak
    role="region"
    aria-label="Aviso de cookies"
    class="fixed bottom-16 lg:bottom-4 inset-x-3 sm:inset-x-auto sm:right-4 sm:max-w-md z-40 bg-inverse-surface text-inverse-on-surface border border-white/15 shadow-2xl p-4 rounded-xl sm:rounded-none"
>
    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <p class="font-body text-xs text-inverse-on-surface/90 leading-relaxed flex-1">
            Usamos únicamente cookies técnicas esenciales para sesión y seguridad.
            <a href="{{ route('legal.cookies') }}" class="underline text-primary-container hover:text-white font-semibold">Ver Política de Cookies</a>.
        </p>
        <button
            type="button"
            @click="accept()"
            class="shrink-0 px-4 py-2 bg-primary hover:bg-primary-container text-on-primary font-label text-xs font-bold uppercase tracking-wider rounded-lg sm:rounded-none transition-colors"
        >
            Aceptar
        </button>
    </div>
</div>
