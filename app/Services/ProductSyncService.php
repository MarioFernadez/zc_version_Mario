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
        $now = now();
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

            // Evita productos sin nombre o con precio <= 0 en Guaraníes
            if ($name === '' || $pricePyg <= 0) {
                continue;
            }

            // Dedup por nombre dentro del mismo CSV (el último valor prevalece)
            $rowsByName[$name] = [
                'store_id' => $store->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'master_product_id' => $mastersByName[$name] ?? null,
                'price' => $pricePyg,
                'category' => trim((string) ($cols[2] ?: 'General')) ?: 'General',
                'stock' => $stock,
                'description' => trim((string) ($cols[4] ?: '')),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $rows = array_values($rowsByName);

        // Protege contra CSV corrupto o vacío que borraría accidentalmente todo el catálogo
        if (empty($rows)) {
            return;
        }

        DB::transaction(function () use ($store, $rows) {
            foreach (array_chunk($rows, 500) as $chunk) {
                Product::upsert(
                    $chunk,
                    ['store_id', 'name'],
                    ['slug', 'master_product_id', 'price', 'category', 'stock', 'description', 'updated_at']
                );
            }

            $validNames = array_column($rows, 'name');
            Product::where('store_id', $store->id)
                ->whereNotIn('name', $validNames)
                ->delete();
        });
    }
}
