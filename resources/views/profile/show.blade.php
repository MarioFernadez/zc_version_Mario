<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Perfil') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                @livewire('profile.update-profile-information-form')

                <x-section-border />
            @endif

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div class="mt-10 sm:mt-0">
                    @livewire('profile.update-password-form')
                </div>

                <x-section-border />
            @endif

            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div class="mt-10 sm:mt-0">
                    @livewire('profile.two-factor-authentication-form')
                </div>

                <x-section-border />
            @endif

            <div class="mt-10 sm:mt-0">
                @livewire('profile.logout-other-browser-sessions-form')
            </div>

            <x-section-border />

            {{-- Eliminación definitiva de cuenta (Requisito Google Play Store) --}}
            <div id="eliminar-cuenta" class="mt-10 sm:mt-0 md:grid md:grid-cols-3 md:gap-6">
                <div class="md:col-span-1 flex justify-between">
                    <div class="px-4 sm:px-0">
                        <h3 class="text-lg font-medium text-red-700">
                            Eliminar Cuenta Definitivamente
                        </h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Elimina de forma permanente tu cuenta, tus sesiones móviles y todos tus datos personales de ZonaCompras. Esta acción no se puede deshacer.
                        </p>
                    </div>
                </div>

                <div class="mt-5 md:mt-0 md:col-span-2">
                    <div class="px-4 py-5 sm:p-6 bg-white shadow sm:rounded-lg border border-red-200">
                        <form method="POST"
                              action="{{ route('profile.delete-account') }}"
                              onsubmit="return confirm('¿Estás seguro de que deseas eliminar tu cuenta y todos tus datos de forma definitiva? Esta acción es irreversible.');"
                              class="space-y-4">
                            @csrf
                            @method('DELETE')

                            <p class="text-sm text-gray-600">
                                Para confirmar la eliminación definitiva de tu cuenta, ingresa tu contraseña actual.
                            </p>

                            <div>
                                <label for="delete_current_password" class="block text-sm font-medium text-gray-700">
                                    Contraseña actual
                                </label>
                                <input id="delete_current_password"
                                       name="current_password"
                                       type="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="Ingresa tu contraseña actual"
                                       class="mt-1 block w-full sm:w-3/4 border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm text-sm" />

                                @if ($errors->accountDeletion->has('current_password'))
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $errors->accountDeletion->first('current_password') }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between pt-2">
                                <a href="{{ route('legal.account-deletion') }}" class="text-xs text-gray-500 underline hover:text-gray-700">
                                    Más información sobre eliminación de datos
                                </a>
                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition">
                                    Eliminar mi cuenta
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
