<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\DeviceToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceTokenController extends BaseApiController
{
    /**
     * Registra o actualiza un token FCM de notificaciones Push para el dispositivo móvil.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:512'],
            'platform' => ['sometimes', 'string', 'in:android,ios,web'],
            'device_name' => ['nullable', 'string', 'max:120'],
        ]);

        DeviceToken::updateOrCreate(
            ['token' => $validated['token']],
            [
                'user_id' => $request->user()?->id,
                'platform' => $validated['platform'] ?? 'android',
                'device_name' => $validated['device_name'] ?? null,
                'last_used_at' => now(),
            ]
        );

        return $this->success(['registered' => true], 'Token de notificaciones registrado.');
    }

    /**
     * Elimina un token FCM al cerrar sesión o desactivar notificaciones.
     */
    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:512'],
        ]);

        DeviceToken::where('token', $validated['token'])
            ->where(function ($q) use ($request) {
                $q->where('user_id', $request->user()?->id)->orWhereNull('user_id');
            })
            ->delete();

        return $this->success(['removed' => true], 'Token de notificaciones eliminado.');
    }
}
