<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <a href="{{ route('home') }}" class="inline-flex items-center">
                <img src="{{ asset('logo-fullZC.webp') }}" alt="ZonaCompras" class="h-8 w-auto">
            </a>
        </x-slot>

        <div class="border-b border-outline-variant pb-4 mb-5">
            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-primary block">RECUPERACIÓN</span>
            <h1 class="font-display text-2xl font-bold text-on-surface mt-1">Restablecer contraseña</h1>
        </div>

        <p class="mb-5 font-body text-xs text-on-surface-variant leading-relaxed">
            ¿Olvidaste tu contraseña? Ingresá tu correo electrónico y te enviaremos un enlace para elegir una nueva.
        </p>

        @if (session('status'))
            <div class="mb-4 p-3 bg-secondary-container text-on-secondary-container font-body text-xs font-semibold">
                {{ session('status') }}
            </div>
        @endif

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-1.5">Correo electrónico</label>
                <input id="email" class="block w-full bg-surface-container-low border border-outline-variant rounded-none px-3.5 py-2.5 text-sm font-body text-on-surface focus:bg-surface focus:border-on-surface focus:ring-0" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
            </div>

            <button type="submit" class="w-full py-3 bg-primary hover:bg-primary-container text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider transition-colors">
                Enviar enlace de recuperación
            </button>

            <p class="text-center font-body text-xs text-on-surface-variant pt-2 border-t border-outline-variant">
                <a href="{{ route('login') }}" class="font-semibold text-on-surface hover:text-primary underline underline-offset-4">← Volver al inicio de sesión</a>
            </p>
        </form>
    </x-authentication-card>
</x-guest-layout>
