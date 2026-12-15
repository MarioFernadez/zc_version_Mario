<?php

namespace App\Console\Commands;

use App\Services\DemoDataService;
use Illuminate\Console\Command;

class DemoSeedCommand extends Command
{
    protected $signature = 'demo:seed';

    protected $description = 'Carga los 100 negocios clasificados de Encarnación como tiendas de muestra (demo)';

    public function handle(DemoDataService $service): int
    {
        $this->info('Cargando 100 negocios de muestra de Encarnación...');

        $stats = $service->seed();

        $this->newLine();
        $this->table(
            ['Métrica', 'Cantidad'],
            [
                ['Tiendas de muestra creadas', $stats['stores_created']],
                ['Tiendas de muestra actualizadas', $stats['stores_updated']],
                ['Total tiendas de muestra activas', $stats['total_demo_stores']],
                ['Productos de muestra cargados', $stats['products_seeded']],
                ['Categorías totales', $stats['categories_total']],
                ['Zonas totales', $stats['zones_total']],
            ]
        );

        $this->info('¡Listo! Para eliminar toda la muestra después, ejecuta: php artisan demo:clear');

        return self::SUCCESS;
    }
}
