<?php

namespace App\Console\Commands;

use App\Services\DemoDataService;
use Illuminate\Console\Command;

class DemoStatusCommand extends Command
{
    protected $signature = 'demo:status';

    protected $description = 'Muestra el estado actual de tiendas de muestra vs tiendas reales';

    public function handle(DemoDataService $service): int
    {
        $status = $service->status();

        $this->table(
            ['Tipo', 'Tiendas', 'Productos'],
            [
                ['Muestra (Demo)', $status['demo_stores'], $status['demo_products']],
                ['Reales', $status['real_stores'], $status['real_products']],
            ]
        );

        $this->line("Archivos SVG de muestra en storage/app/public: {$status['demo_files']}");

        return self::SUCCESS;
    }
}
