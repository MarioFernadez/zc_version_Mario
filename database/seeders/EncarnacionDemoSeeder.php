<?php

namespace Database\Seeders;

use App\Services\DemoDataService;
use Illuminate\Database\Seeder;

class EncarnacionDemoSeeder extends Seeder
{
    /**
     * Carga los 100 negocios clasificados de Encarnación como tiendas de Muestra (is_demo = true).
     */
    public function run(): void
    {
        $service = app(DemoDataService::class);
        $stats = $service->seed();

        if ($this->command) {
            $this->command->info("Muestra de Encarnación cargada: {$stats['stores_created']} creadas, {$stats['stores_updated']} actualizadas ({$stats['total_demo_stores']} tiendas demo totales, {$stats['products_seeded']} productos).");
        }
    }
}
