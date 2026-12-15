<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateAdminStoreCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin-store';
    protected $description = 'Crea la tienda Soteweb para el administrador con productos iniciales';

    public function handle()
    {
        $admin = \App\Models\User::where('role', 'admin')->first();
        if (!$admin) {
            $this->error('No se encontró un usuario administrador.');
            return;
        }

        $plan = \App\Models\Plan::first();
        $category = \App\Models\StoreCategory::first();
        $zone = \App\Models\Zone::first();

        $store = \App\Models\Store::updateOrCreate(
            ['slug' => 'soteweb'],
            [
                'owner_id' => $admin->id,
                'name' => 'Soteweb',
                'description' => 'Especialistas en productos de tecnología e informática de alto rendimiento.',
                'status' => 'approved',
                'plan_id' => $plan ? $plan->id : null,
                'category_id' => $category ? $category->id : null,
                'zone_id' => $zone ? $zone->id : null,
                'sync_mode' => 'manual',
            ]
        );

        $csvPath = 'price_lists/' . $store->id . '_price_list.csv';
        $products = [
            ["Nombre", "Precio", "Categoria", "Stock"],
            ["Laptop Gamer Pro", "7500000", "Laptops", "5"],
            ["Monitor 4K 27 pulg", "2800000", "Monitores", "10"],
            ["Teclado Mecánico RGB", "450000", "Accesorios", "25"],
            ["Mouse Inalámbrico", "180000", "Accesorios", "30"],
            ["Disco SSD 1TB NVMe", "650000", "Componentes", "15"],
            ["Memoria RAM 16GB DDR4", "550000", "Componentes", "20"],
            ["Procesador Intel i7 12va", "2400000", "Pre-armados", "8"],
            ["Tarjeta de Video RTX 4060", "3200000", "Componentes", "5"],
            ["Impresora Multifunción", "1100000", "Oficina", "12"],
            ["Router Wi-Fi 6 Pro", "850000", "Redes", "18"]
        ];

        $content = "";
        foreach ($products as $row) {
            $content .= implode(";", $row) . "\n";
        }

        \Illuminate\Support\Facades\Storage::disk('public')->put($csvPath, $content);
        $store->update(['price_list_csv_path' => $csvPath]);

        \App\Services\ProductSyncService::sync($store);

        $this->info('Tienda Soteweb creada y productos cargados con éxito.');
    }
}
