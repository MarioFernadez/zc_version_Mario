<x-guest-layout>
    <div class="min-h-screen bg-slate-50 flex flex-col items-center justify-center p-4">
        <div class="max-w-md w-full">
            <!-- Brand Logo -->
            <div class="flex justify-center mb-10">
                <a href="/">
                    <img src="{{ asset('logo-fullZC.webp') }}" alt="ZonaCompras" class="h-10 w-auto">
                </a>
            </div>

            <!-- Card Content -->
            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/60 p-8 sm:p-12 border border-slate-100 relative overflow-hidden">
                <!-- Top Accent Line -->
                <div class="absolute top-0 left-0 right-0 h-2 bg-indigo-600"></div>

                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-50 rounded-[2rem] text-indigo-600 mb-6 italic">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight mb-4">Verificá tu Email</h2>
                    <p class="text-slate-500 font-medium leading-relaxed">
                        ¡Casi listo! Antes de continuar, necesitamos que confirmes tu dirección de correo electrónico haciendo clic en el enlace que acabamos de enviarte.
                    </p>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-8 p-4 bg-emerald-50 rounded-2xl border border-emerald-100 text-sm font-bold text-emerald-700 text-center animate-pulse">
                        {{ __('Se ha enviado un nuevo enlace de verificación al correo que proporcionaste.') }}
                    </div>
                @endif

                <div class="space-y-6">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="w-full bg-slate-900 text-white px-8 py-4 rounded-2xl font-black transition transform active:scale-95 hover:bg-indigo-600 shadow-xl shadow-slate-200">
                            {{ __('Reenviar Email de Verificación') }}
                        </button>
                    </form>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                        <a href="{{ route('profile.show') }}" class="text-sm font-bold text-slate-400 hover:text-indigo-600 transition tracking-tight">
                            {{ __('Editar Perfil') }}
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-bold text-red-400 hover:text-red-600 transition tracking-tight">
                                {{ __('Cerrar Sesión') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <p class="mt-8 text-center text-slate-400 text-xs font-black uppercase tracking-[0.2em]">
                ZonaCompras • Premium Experience
            </p>
        </div>
    </div>
</x-guest-layout>
