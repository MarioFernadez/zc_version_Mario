<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Requests\Api\V1\Auth\ResetPasswordRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends BaseApiController
{
    /**
     * Registro de nuevo usuario y emisión de Bearer Token Sanctum.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->string('name')->trim()->toString(),
            'email' => $request->string('email')->lower()->trim()->toString(),
            'password' => Hash::make($request->string('password')->toString()),
            'role' => 'user',
        ]);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar el correo de verificación al registrar usuario vía API.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        $tokenPayload = $this->issueToken($user, $request->string('device_name')->toString());

        $user->loadCount('ownedStores');

        return $this->created([
            'user' => new UserResource($user),
            'token' => $tokenPayload['access_token'],
            'token_type' => 'Bearer',
            'expires_at' => $tokenPayload['expires_at'],
        ], 'Usuario registrado correctamente.');
    }

    /**
     * Inicio de sesión móvil con emisión de token personal Sanctum.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $email = $request->string('email')->lower()->trim()->toString();
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($request->string('password')->toString(), $user->password)) {
            return $this->error(
                'Las credenciales proporcionadas son incorrectas.',
                401,
                'INVALID_CREDENTIALS'
            );
        }

        $deviceName = $request->string('device_name')->toString();

        // Evita acumulación de tokens duplicados del mismo dispositivo si el cliente lo solicita
        if ($request->boolean('revoke_existing_device', true)) {
            $user->tokens()->where('name', $deviceName)->delete();
        }

        $tokenPayload = $this->issueToken($user, $deviceName);

        $user->load(['ownedStores:id,owner_id,name,slug,status,is_suspended,logo'])
            ->loadCount('ownedStores');

        return $this->success([
            'user' => new UserResource($user),
            'token' => $tokenPayload['access_token'],
            'token_type' => 'Bearer',
            'expires_at' => $tokenPayload['expires_at'],
        ], 'Inicio de sesión exitoso.');
    }

    /**
     * Retorna el perfil del usuario autenticado y sus tiendas vinculadas.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()
            ->load(['ownedStores:id,owner_id,name,slug,status,is_suspended,logo'])
            ->loadCount('ownedStores');

        return $this->success([
            'user' => new UserResource($user),
        ], 'Perfil obtenido correctamente.');
    }

    /**
     * Cierra la sesión del dispositivo actual revocando únicamente el Bearer Token activo.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->success(null, 'Sesión cerrada correctamente.');
    }

    /**
     * Cierra sesión en todos los dispositivos móviles del usuario.
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return $this->success(null, 'Todas las sesiones fueron cerradas correctamente.');
    }

    /**
     * Envía enlace/token de recuperación de contraseña al correo registrado.
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return $this->success(
                ['status' => __($status)],
                'Si el correo existe en ZonaCompras, recibirás las instrucciones de recuperación.'
            );
        }

        return $this->error(
            __($status),
            422,
            'PASSWORD_RESET_LINK_FAILED'
        );
    }

    /**
     * Restablece la contraseña usando el token de recuperación y revoca tokens previos.
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Revoca todos los tokens móviles previos por seguridad
                $user->tokens()->delete();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->success(
                ['status' => __($status)],
                'Contraseña restablecida correctamente. Inicia sesión nuevamente.'
            );
        }

        return $this->error(
            __($status),
            422,
            'PASSWORD_RESET_FAILED'
        );
    }

    /**
     * Emite un Personal Access Token de Sanctum con habilidades y expiración controlada.
     *
     * @return array{access_token: string, expires_at: string|null}
     */
    private function issueToken(User $user, string $deviceName): array
    {
        $expirationMinutes = config('sanctum.expiration');
        $expiresAt = $expirationMinutes ? now()->addMinutes((int) $expirationMinutes) : null;

        $abilities = match ($user->role) {
            'admin' => ['mobile:access', 'store:manage', 'admin:access'],
            'store_owner' => ['mobile:access', 'store:manage'],
            default => ['mobile:access'],
        };

        $newToken = $user->createToken($deviceName, $abilities, $expiresAt);

        return [
            'access_token' => $newToken->plainTextToken,
            'expires_at' => $expiresAt?->toIso8601String(),
        ];
    }
}
