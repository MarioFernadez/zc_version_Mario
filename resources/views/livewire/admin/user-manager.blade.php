<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase">Total Usuarios</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="text-indigo-500 opacity-20">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase">Administradores</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['admins'] }}</h3>
                    </div>
                    <div class="text-emerald-500 opacity-20">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622l-0.382-3.016z" /></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase">Usuarios Estándar</p>
                        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['users'] }}</h3>
                    </div>
                    <div class="text-amber-500 opacity-20">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- User List -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
            <div class="p-8 border-b border-slate-100 bg-white sticky top-0 z-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 flex items-center">
                            <svg class="h-7 w-7 mr-3 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            Gestión de Usuarios
                        </h2>
                        <p class="text-slate-500 mt-1">Administra los accesos y roles de la plataforma</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input wire:model.live="search" type="text" placeholder="Nombre o email..." class="rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
                        <select wire:model.live="roleFilter" class="rounded-xl border-slate-200 text-sm focus:ring-indigo-500">
                            <option value="">Todos los roles</option>
                            <option value="admin">Administradores</option>
                            <option value="user">Usuarios Estándar</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="p-8 overflow-x-auto">
                @if(session()->has('message'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl font-bold text-sm">
                        {{ session('message') }}
                    </div>
                @endif

                @if(session()->has('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl font-bold text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="space-y-4">
                    @forelse($users as $user)
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-6 bg-slate-50 rounded-2xl border border-slate-200 group hover:border-indigo-300 transition-all duration-300">
                            <div class="flex items-center space-x-5">
                                <div class="h-12 w-12 bg-white rounded-full flex items-center justify-center overflow-hidden border border-slate-200 shrink-0">
                                    @if($user->profile_photo_url)
                                        <img src="{{ $user->profile_photo_url }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-lg font-black text-indigo-500">{{ substr($user->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <h3 class="text-lg font-bold text-slate-900">{{ $user->name }}</h3>
                                        @if($user->role === 'admin')
                                             <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] uppercase font-black rounded-full border border-indigo-200">Admin</span>
                                         @else
                                             <span class="px-2 py-0.5 bg-slate-200 text-slate-600 text-[10px] uppercase font-black rounded-full border border-slate-300">Usuario</span>
                                         @endif

                                         @if($user->email_verified_at)
                                             <span class="flex items-center text-blue-500 font-black text-[10px] uppercase tracking-tighter" title="Email Verificado">
                                                 <svg class="h-3.5 w-3.5 mr-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                                 Verificado
                                             </span>
                                         @endif

                                         @if($user->id === auth()->id())
                                             <span class="px-2 py-0.5 bg-amber-100 text-amber-700 text-[10px] uppercase font-black rounded-full border border-amber-200">Tú</span>
                                         @endif
                                    </div>
                                    <div class="text-xs text-slate-400 mt-1 lowercase font-bold tracking-wider">
                                        {{ $user->email }} • Miembro desde: {{ $user->created_at->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 mt-4 md:mt-0">
                                @if(!$user->email_verified_at)
                                    <button wire:click="verifyUser({{ $user->id }})" 
                                            onclick="confirm('¿Estás seguro de verificar este email manualmente? El usuario podrá acceder al panel de inmediato.') || event.stopImmediatePropagation()"
                                            class="px-4 py-2 bg-emerald-100 text-emerald-700 hover:bg-emerald-200 rounded-lg text-xs font-black transition border border-emerald-200 flex items-center shadow-sm group/verify">
                                        <svg class="h-4 w-4 mr-1.5 transition-transform group-hover/verify:scale-125" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" /></svg>
                                        Confirmar Email
                                    </button>
                                @endif

                                @if($user->role === 'admin')
                                    <button wire:click="updateUserRole({{ $user->id }}, 'user')" 
                                            onclick="confirm('¿Estás seguro de quitar los permisos de administrador?') || event.stopImmediatePropagation()"
                                            class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-xs font-bold transition shadow-sm">
                                        Hacer Usuario
                                    </button>
                                @else
                                    <button wire:click="updateUserRole({{ $user->id }}, 'admin')" 
                                            onclick="confirm('¿Estás seguro de otorgar permisos de administrador?') || event.stopImmediatePropagation()"
                                            class="px-4 py-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                        Hacer Admin
                                    </button>
                                @endif
                                
                                <button wire:click="deleteUser({{ $user->id }})" 
                                        onclick="confirm('¿Estás seguro de eliminar este usuario permanentemente? Esta acción borrará todas sus tiendas y datos asociados.') || event.stopImmediatePropagation()"
                                        class="px-4 py-2 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-xs font-bold transition border border-red-100 italic">
                                    Eliminar
                                </button>
                            </div>

                        </div>
                    @empty
                        <div class="text-center py-20 grayscale opacity-40">
                            <svg class="h-20 w-20 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            <p class="text-lg font-bold">No se encontraron usuarios</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
