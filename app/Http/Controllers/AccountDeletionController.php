<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AccountDeletionController extends Controller
{
    /**
     * Elimina definitivamente la cuenta del usuario autenticado y sus datos personales.
     * Cumple con el requisito obligatorio de eliminación in-app de Google Play Store.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('accountDeletion', [
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.required' => 'Debes ingresar tu contraseña actual para confirmar la eliminación.',
            'current_password.current_password' => 'La contraseña ingresada no coincide con tu contraseña actual.',
        ]);

        $user = $request->user();

        // Cerrar sesión ANTES de eliminar al usuario para evitar que logout()->cycleRememberToken()
        // vuelva a guardar/re-insertar el modelo eliminado en la tabla users.
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        DB::transaction(function () use ($user) {
            // 1. Revocar todos los tokens API (Sanctum / App móvil)
            if (method_exists($user, 'tokens')) {
                $user->tokens()->delete();
            }

            // 2. Eliminar sesiones activas en base de datos
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }

            // 3. Eliminar foto de perfil si existe
            if (method_exists($user, 'deleteProfilePhoto')) {
                $user->deleteProfilePhoto();
            }

            // 4. Eliminar archivos de tiendas propias antes de borrar en cascada
            foreach ($user->ownedStores()->get() as $store) {
                if ($store->logo) {
                    Storage::disk('public')->delete($store->logo);
                }
                if ($store->cover_image) {
                    Storage::disk('public')->delete($store->cover_image);
                }
                if ($store->price_list_csv_path) {
                    Storage::disk('public')->delete($store->price_list_csv_path);
                }
            }

            // 5. Anonimizar registros de auditoría si existen para no romper integridad
            if (Schema::hasTable('activity_logs')) {
                DB::table('activity_logs')
                    ->where('user_id', $user->id)
                    ->update(['user_id' => null]);
            }

            // 6. Eliminar definitivamente el registro del usuario (cascade elimina tiendas y datos asociados)
            $user->delete();
        });

        return redirect()
            ->route('home')
            ->with('status', 'Tu cuenta y todos tus datos personales fueron eliminados definitivamente de ZonaCompras.');
    }
}
