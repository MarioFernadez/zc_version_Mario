<?php

use App\Http\Controllers\Api\StoreSyncController;
use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - ZonaCompras
|--------------------------------------------------------------------------
|
| Todas las rutas móviles y de integración externa se versionan bajo /api/v1.
| Seguridad: Sanctum Bearer Token + Rate Limiting (throttle).
|
*/

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Healthcheck público para monitoreo / app startup
    Route::get('/health', function () {
        return response()->json([
            'success' => true,
            'message' => 'ZonaCompras API v1 operativa.',
            'data' => [
                'status' => 'ok',
                'currency' => 'PYG',
            ],
            'meta' => [
                'api_version' => 'v1',
                'timestamp' => now()->toIso8601String(),
            ],
        ]);
    })->middleware('throttle:60,1')->name('health');

    // Autenticación móvil pública (Rate limit estricto anti brute-force)
    Route::prefix('auth')->name('auth.')->middleware('throttle:10,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
    });

    // Rutas protegidas con Laravel Sanctum (Bearer Token)
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::prefix('auth')->name('auth.')->group(function () {
            Route::get('/me', [AuthController::class, 'me'])->name('me');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('/logout-all', [AuthController::class, 'logoutAll'])->name('logout-all');
        });

        // Registro de tokens Push FCM (Firebase Cloud Messaging)
        Route::post('/devices/fcm-token', [\App\Http\Controllers\Api\V1\DeviceTokenController::class, 'store'])->name('devices.fcm.store');
        Route::delete('/devices/fcm-token', [\App\Http\Controllers\Api\V1\DeviceTokenController::class, 'destroy'])->name('devices.fcm.destroy');
    });

    // Sincronización desde POS (endpoint existente preservado)
    Route::post('/sync/catalog', [StoreSyncController::class, 'sync'])
        ->middleware('throttle:30,1')
        ->name('sync.catalog');
});
