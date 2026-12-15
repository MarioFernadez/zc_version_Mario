<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Store;
use App\Services\ProductSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreSyncController extends Controller
{
    public function sync(Request $request): JsonResponse
    {
        // Solo aceptar token vía cabecera HTTP para evitar fugas en logs de URL/Nginx
        $apiToken = $request->header('X-API-TOKEN');

        if (! is_string($apiToken) || trim($apiToken) === '') {
            return response()->json([
                'success' => false,
                'message' => 'Cabecera X-API-TOKEN no proporcionada.',
                'error_code' => 'MISSING_API_TOKEN',
            ], 401);
        }

        $store = Store::where('api_token', $apiToken)->first();

        if (! $store || ! hash_equals((string) $store->api_token, $apiToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Tienda no encontrada o token inválido.',
                'error_code' => 'INVALID_API_TOKEN',
            ], 401);
        }

        if ($store->is_suspended || $store->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Esta tienda no está habilitada para sincronizar catálogo.',
                'error_code' => 'STORE_INACTIVE',
            ], 403);
        }

        if ($store->sync_mode !== 'api') {
            return response()->json([
                'success' => false,
                'message' => 'Esta tienda no tiene activa la sincronización por API.',
                'error_code' => 'API_SYNC_DISABLED',
            ], 403);
        }

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:5000'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.price' => ['required', 'numeric', 'min:1'],
            'items.*.category' => ['nullable', 'string', 'max:120'],
            'items.*.stock' => ['nullable', 'integer', 'min:0'],
            'items.*.description' => ['nullable', 'string', 'max:2000'],
        ]);

        $items = $validated['items'];

        // Generar CSV normalizado (Guaraníes enteros sin decimales y stock >= 0)
        $filename = 'price_lists/' . $store->id . '_sync_' . time() . '.csv';
        $headers = ['Nombre', 'Precio', 'Categoría', 'Stock', 'Descripción'];

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers, ';');

        $validCount = 0;
        foreach ($items as $item) {
            $pricePyg = (int) round((float) $item['price']);
            if ($pricePyg <= 0) {
                continue;
            }

            fputcsv($handle, [
                trim($item['name']),
                $pricePyg,
                trim($item['category'] ?? 'General') ?: 'General',
                max(0, (int) ($item['stock'] ?? 0)),
                trim($item['description'] ?? ''),
            ], ';');
            $validCount++;
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        if ($validCount === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No se recibieron productos con precio válido en Guaraníes.',
                'error_code' => 'NO_VALID_ITEMS',
            ], 422);
        }

        $oldPath = $store->price_list_csv_path;
        Storage::disk('public')->put($filename, $csvContent);

        $store->update(['price_list_csv_path' => $filename]);

        ProductSyncService::sync($store);

        if ($oldPath && $oldPath !== $filename && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        ActivityLog::log("Sincronizó catálogo POS vía API ({$validCount} productos) para {$store->name}", 'info', $store);

        return response()->json([
            'success' => true,
            'message' => 'Catálogo sincronizado con éxito.',
            'data' => [
                'count' => $validCount,
                'currency' => 'PYG',
                'timestamp' => now()->toIso8601String(),
            ],
        ]);
    }
}
