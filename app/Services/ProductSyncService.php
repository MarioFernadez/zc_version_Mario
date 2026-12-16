<?php

namespace App\Services;

use App\Models\MasterProduct;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSyncService
{
    public static function sync(Store $store): void
    {
        if (! $store->price_list_csv_path || ! Storage::disk('public')->exists($store->price_list_csv_path)) {
            return;
        }

        $content = Storage::disk('public')->get($store->price_list_csv_path);
        $lines = preg_split('/\r\n|\r|\n/', $content);
        $headerProcessed = false;

        // Pre-cargar mapa de MasterProducts en 1 sola consulta (elimina N+1)
        $mastersByName = MasterProduct::pluck('id', 'name');
        $rowsByName = [];

        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            $cols = str_getcsv($line, ';');
            if (count($cols) < 2) {
                $cols = str_getcsv($line, ',');
            }

            if (! $headerProcessed) {
                $headerProcessed = true;
                continue;
            }

            $cols = array_pad($cols, 5, '');
            $name = trim((string) $cols[0]);
            $pricePyg = (int) round((float) ($cols[1] ?: 0));
            $stock = max(0, (int) ($cols[3] ?: 0));

            if ($name === '' || $pricePyg <= 0) {
                continue;
            }

            $rowsByName[$name] = [
                'store_id' => $store->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'master_product_id' => $mastersByName[$name] ?? null,
                'price' => $pricePyg,
                'category' => trim((string) ($cols[2] ?: 'General')) ?: 'General',
                'stock' => $stock,
                'description' => trim((string) ($cols[4] ?: '')),
            ];
        }

        if (empty($rowsByName)) {
            return;
        }

        DB::transaction(function () use ($store, $rowsByName) {
            // Cargar existentes agrupados por nombre para actualizar 1 y borrar duplicados viejos
            $existingByName = Product::where('store_id', $store->id)
                ->orderBy('id', 'asc')
                ->get()
                ->groupBy('name');

            $keepIds = [];

            foreach ($rowsByName as $name => $data) {
                $matches = $existingByName->get($name);

                if ($matches && $matches->isNotEmpty()) {
                    $primary = $matches->first();
                    $primary->update($data);
                    $keepIds[] = $primary->id;
                } else {
                    $created = Product::create($data);
                    $keepIds[] = $created->id;
                }
            }

            // Elimina tanto productos quitados del CSV como cualquier fila duplicada del mismo producto
            Product::where('store_id', $store->id)
                ->whereNotIn('id', $keepIds)
                ->delete();
        });
    }
}
