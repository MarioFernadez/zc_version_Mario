<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class EnableUnaccent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:enable-unaccent';

    public function handle()
    {
        try {
            \Illuminate\Support\Facades\DB::statement('CREATE EXTENSION IF NOT EXISTS unaccent');
            $this->info('Extensión unaccent habilitada con éxito.');
        } catch (\Exception $e) {
            $this->error('Error al habilitar unaccent: ' . $e->getMessage());
            $this->info('Probablemente el usuario de base de datos no tiene permisos de superusuario.');
        }
    }
}
