<?php

namespace App\Services;

use App\Models\Store;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductSyncService
{
    public static function sync(Store $store)
    {
        if (!$store->price_list_csv_path || !Storage::disk('public')->exists($store->price_list_csv_path)) {
            return;
        }

        $content = Storage::disk('public')->get($store->price_list_csv_path);
        $lines = explode("\n", str_replace("\r", "", $content));
        $headerProcessed = false;
        
        $currentProducts = [];

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            
            $cols = str_getcsv($line, ";");
            if (count($cols) < 2) $cols = str_getcsv($line, ",");
            
            if (!$headerProcessed) {
                $headerProcessed = true;
                continue;
            }

            $cols = array_pad($cols, 5, '');
            $name = $cols[0];
            if (empty($name)) continue;

            // AUTO-LINK to MasterProduct if name matches exactly
            $master = \App\Models\MasterProduct::where('name', $name)->first();

            $product = Product::updateOrCreate(
                ['store_id' => $store->id, 'name' => $name],
                [
                    'master_product_id' => $master?->id,
                    'price' => (float)($cols[1] ?: 0),
                    'category' => $cols[2] ?: '',
                    'stock' => (int)($cols[3] ?: 0),
                    'description' => $cols[4] ?: '',
                ]
            );
            
            $currentProducts[] = $product->id;
        }

        // Optional: Remove products that are no longer in the CSV
        Product::where('store_id', $store->id)
            ->whereNotIn('id', $currentProducts)
            ->delete();
    }
}
