{{-- Toast flotante editorial + helper global window.zcShare() (nativo en Android/iOS) --}}
<div x-data="{
        show: false,
        message: '',
        actionUrl: null,
        actionLabel: null,
        timer: null,
        notify(detail) {
            this.message = detail.message || 'Acción realizada.';
            this.actionUrl = detail.actionUrl || null;
            this.actionLabel = detail.actionLabel || null;
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => { this.show = false; }, 3200);
        }
     }"
     @zc-toast.window="notify($event.detail)"
     x-init="
        window.addEventListener('wishlistUpdated', () => {
            notify({
                message: 'Lista de favoritos actualizada',
                actionUrl: '{{ route('wishlist') }}',
                actionLabel: 'Ver favoritos'
            });
        });
     "
     x-show="show"
     x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 translate-y-3"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-3"
     class="fixed bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2 z-[120] w-[calc(100%-2rem)] max-w-md bg-inverse-surface text-inverse-on-surface border border-outline px-4 py-3 shadow-2xl flex items-center justify-between gap-3">
    <span class="font-body text-xs sm:text-sm font-medium" x-text="message"></span>
    <template x-if="actionUrl">
        <a :href="actionUrl" class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary-container hover:underline shrink-0" x-text="actionLabel"></a>
    </template>
</div>

<script>
    window.zcShare = async function ({ title, text, url }) {
        if (navigator.share) {
            try {
                await navigator.share({ title, text, url });
                return;
            } catch (err) {
                if (err && err.name === 'AbortError') return;
            }
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            try {
                await navigator.clipboard.writeText(url);
                window.dispatchEvent(new CustomEvent('zc-toast', {
                    detail: { message: 'Enlace copiado para compartir' }
                }));
                return;
            } catch (_) {}
        }

        window.prompt('Copia este enlace:', url);
    };
</script>
