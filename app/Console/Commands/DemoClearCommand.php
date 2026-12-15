<?php

namespace App\Console\Commands;

use App\Services\DemoDataService;
use Illuminate\Console\Command;

class DemoClearCommand extends Command
{
    protected $signature = 'demo:clear
                            {--force : Ejecutar sin pedir confirmación interactiva}
                            {--clean-meta : Eliminar también categorías y zonas creadas por la demo si quedaron vacías}';

    protected $description = 'Elimina únicamente las tiendas de muestra (is_demo = true), sus productos y archivos generados';

    public function handle(DemoDataService $service): int
    {
        $current = $service->status();

        if ($current['demo_stores'] === 0 && $current['demo_files'] === 0) {
            $this->info('No hay tiendas ni archivos de muestra para eliminar.');
            return self::SUCCESS;
        }

        if (!$this->option('force')) {
            $confirm = $this->confirm(
                "Se eliminarán {$current['demo_stores']} tiendas de muestra, {$current['demo_products']} productos demo y {$current['demo_files']} archivos generados. Las {$current['real_stores']} tiendas reales NO se tocarán. ¿Continuar?",
                true
            );

            if (!$confirm) {
                $this->warn('Operación cancelada.');
                return self::SUCCESS;
            }
        }

        $stats = $service->clear((bool) $this->option('clean-meta'));

        $this->newLine();
        $this->table(
            ['Elemento', 'Resultado'],
            [
                ['Tiendas de muestra eliminadas', $stats['stores_deleted']],
                ['Productos de muestra eliminados', $stats['products_deleted']],
                ['Archivos SVG demo eliminados', $stats['files_deleted']],
                ['Usuario demo eliminado', $stats['owner_deleted'] ? 'Sí' : 'No'],
                ['Categorías vacías eliminadas', $stats['categories_deleted']],
                ['Zonas vacías eliminadas', $stats['zones_deleted']],
                ['Tiendas reales intactas', $stats['real_stores_remaining']],
            ]
        );

        $this->info('Limpieza de datos de muestra completada.');

        return self::SUCCESS;
    }
}
