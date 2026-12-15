<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <a href="{{ route('home') }}" class="inline-flex items-center">
                <img src="{{ asset('logo-fullZC.webp') }}" alt="ZonaCompras" class="h-8 w-auto">
            </a>
        </x-slot>

        <div class="border-b border-outline-variant pb-4 mb-5">
            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary block">ALTA DE COMERCIOS</span>
            <h1 class="font-display text-2xl font-bold text-on-surface mt-1">Registrar mi tienda</h1>
        </div>

        {{-- Aviso informativo para nuevos registros --}}
        <div class="mb-6 bg-surface-container-low border-l-4 border-primary p-4">
            <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary mb-1">Registro exclusivo para comercios</p>
            <p class="font-body text-xs text-on-surface-variant leading-relaxed">
                Este registro es <strong class="text-on-surface">exclusivamente para dueños de tiendas o comercios</strong> que desean publicar su perfil y catálogo en ZonaCompras.
            </p>
            <p class="font-body text-xs text-on-surface-variant mt-1.5 leading-relaxed">
                Ingresá un <strong class="text-on-surface">correo electrónico válido</strong> para recibir el enlace de verificación antes de acceder al panel.
            </p>
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-1.5">Nombre completo</label>
                <input id="name" class="block w-full bg-surface-container-low border border-outline-variant rounded-none px-3.5 py-2.5 text-sm font-body text-on-surface focus:bg-surface focus:border-on-surface focus:ring-0" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
            </div>

            <div>
                <label for="email" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-1.5">Correo electrónico</label>
                <input id="email" class="block w-full bg-surface-container-low border border-outline-variant rounded-none px-3.5 py-2.5 text-sm font-body text-on-surface focus:bg-surface focus:border-on-surface focus:ring-0" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
            </div>

            <div>
                <label for="password" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-1.5">Contraseña</label>
                <input id="password" class="block w-full bg-surface-container-low border border-outline-variant rounded-none px-3.5 py-2.5 text-sm font-body text-on-surface focus:bg-surface focus:border-on-surface focus:ring-0" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div>
                <label for="password_confirmation" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-1.5">Confirmar contraseña</label>
                <input id="password_confirmation" class="block w-full bg-surface-container-low border border-outline-variant rounded-none px-3.5 py-2.5 text-sm font-body text-on-surface focus:bg-surface focus:border-on-surface focus:ring-0" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="pt-1">
                    <label for="terms" class="flex items-start gap-2">
                        <x-checkbox name="terms" id="terms" required class="mt-0.5 rounded-none border-outline-variant text-primary focus:ring-primary" />
                        <span class="font-body text-xs text-on-surface-variant">
                            {!! __('Acepto los :terms_of_service y la :privacy_policy', [
                                'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-on-surface hover:text-primary">'.__('Términos de Servicio').'</a>',
                                'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-on-surface hover:text-primary">'.__('Política de Privacidad').'</a>',
                            ]) !!}
                        </span>
                    </label>
                </div>
            @endif

            <div class="pt-3 space-y-3">
                <button type="submit" class="w-full py-3 bg-primary hover:bg-primary-container text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                    Crear cuenta comercial
                </button>

                <p class="text-center font-body text-xs text-on-surface-variant pt-2 border-t border-outline-variant">
                    ¿Ya tienes una cuenta?
                    <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline underline-offset-4">Iniciar sesión</a>
                </p>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
