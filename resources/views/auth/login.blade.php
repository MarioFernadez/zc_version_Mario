<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <a href="{{ route('home') }}" class="inline-flex items-center">
                <img src="{{ asset('logo-fullZC.webp') }}" alt="ZonaCompras" class="h-8 w-auto">
            </a>
        </x-slot>

        <div class="border-b border-outline-variant pb-4 mb-6">
            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary block">PANEL DE COMERCIOS</span>
            <h1 class="font-display text-2xl font-bold text-on-surface mt-1">Iniciar Sesión</h1>
            <p class="font-body text-xs text-on-surface-variant mt-1">
                Acceso exclusivo para administradores y propietarios de tiendas.
            </p>
        </div>

        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 p-3 bg-secondary-container text-on-secondary-container font-body text-xs font-semibold">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-1.5">Correo electrónico</label>
                <input id="email" class="block w-full bg-surface-container-low border border-outline-variant rounded-none px-3.5 py-2.5 text-sm font-body text-on-surface focus:bg-surface focus:border-on-surface focus:ring-0" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
            </div>

            <div>
                <label for="password" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-1.5">Contraseña</label>
                <input id="password" class="block w-full bg-surface-container-low border border-outline-variant rounded-none px-3.5 py-2.5 text-sm font-body text-on-surface focus:bg-surface focus:border-on-surface focus:ring-0" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" class="rounded-none border-outline-variant text-primary focus:ring-primary" />
                    <span class="ml-2 font-body text-xs text-on-surface-variant">Recordarme</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="font-body text-xs text-on-surface-variant hover:text-primary underline underline-offset-4" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>

            <div class="pt-3 space-y-3">
                <button type="submit" class="w-full py-3 bg-primary hover:bg-primary-container text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                    Ingresar a mi cuenta
                </button>

                <p class="text-center font-body text-xs text-on-surface-variant pt-2 border-t border-outline-variant">
                    ¿Tenés un comercio y aún no estás registrado?
                    <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline underline-offset-4">Registrar mi tienda</a>
                </p>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
