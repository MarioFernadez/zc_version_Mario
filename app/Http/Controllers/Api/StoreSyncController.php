<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreSyncController extends Controller
{
    public function sync(Request $request)
    {
        $apiToken = $request->header('X-API-TOKEN') ?: $request->input('api_token');
        
        if (!$apiToken) {
            return response()->json(['message' => 'API Token no proporcionado.'], 401);
        }

        $store = Store::where('api_token', $apiToken)->first();

        if (!$store) {
            return response()->json(['message' => 'Tienda no encontrada o token inválido.'], 404);
        }

        if ($store->sync_mode !== 'api') {
            return response()->json(['message' => 'Esta tienda no tiene activa la sincronización por API.'], 403);
        }

        $items = $request->input('items', []);

        if (empty($items)) {
            return response()->json(['message' => 'No se proporcionaron productos para sincronizar.'], 400);
        }

        // Generar CSV desde los items recibidos
        $filename = 'price_lists/' . $store->id . '_sync_' . time() . '.csv';
        $headers = ['Nombre', 'Precio', 'Categoría', 'Stock'];
        
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers, ';');
        
        foreach ($items as $item) {
            $price = (float) ($item['price'] ?? 0);
            
            // Omitir productos sin precio válido
            if ($price <= 0) continue;

            fputcsv($handle, [
                $item['name'] ?? 'Sin nombre',
                $price,
                $item['category'] ?? 'General',
                $item['stock'] ?? 0
            ], ';');
        }
        
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        // Guardar el nuevo archivo
        Storage::disk('public')->put($filename, $csvContent);

        // Eliminar archivo viejo si existe
        if ($store->price_list_csv_path) {
            Storage::disk('public')->delete($store->price_list_csv_path);
        }

        // Actualizar la ruta en la base de datos
        $store->update(['price_list_csv_path' => $filename]);

        \App\Services\ProductSyncService::sync($store);

        return response()->json([
            'message' => 'Catálogo sincronizado con éxito.',
            'count' => count($items),
            'timestamp' => now()->toDateTimeString()
        ]);
    }
}
