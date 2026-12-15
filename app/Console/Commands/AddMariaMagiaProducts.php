<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AddMariaMagiaProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-maria-magia-products';
    protected $description = 'Agrega 5 productos de accesorios a la tienda Maria Magia';

    public function handle()
    {
        $store = \App\Models\Store::where('name', 'like', '%Maria magia en tu cabello%')->first();
        
        if (!$store) {
            $this->error('No se encontró la tienda Maria Magia.');
            return;
        }

        $products = [
            ["Vincha de Perlas Elegante", "45000", "Accesorios", "15"],
            ["Set de Clips con Brillos", "25000", "Accesorios", "20"],
            ["Lazo de Seda Bordó", "35000", "Accesorios", "10"],
            ["Cepillo Profesional Desenredante", "65000", "Accesorios", "8"],
            ["Coleteros de Terciopelo (Set x3)", "30000", "Accesorios", "25"]
        ];

        // 1. Prepare CSV
        $filename = 'price_lists/' . $store->id . '_price_list.csv';
        $content = "Nombre;Precio;Categoría;Stock\n";
        foreach ($products as $row) {
            $content .= implode(";", $row) . "\n";
        }

        \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $content);

        // 2. Update Store
        $store->update(['price_list_csv_path' => $filename]);

        // 3. Sync to Database
        \App\Services\ProductSyncService::sync($store);

        $this->info('Productos agregados a Maria Magia con éxito.');
    }
}
