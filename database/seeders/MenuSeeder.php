<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            // Header
            ['label' => 'Inicio', 'url' => '/', 'location' => 'header', 'order_index' => 1],
            ['label' => 'Tiendas', 'url' => '/tiendas', 'location' => 'header', 'order_index' => 2],
            ['label' => 'Qué hacemos', 'url' => '/quienes-somos', 'location' => 'header', 'order_index' => 3],
            
            // Footer
            ['label' => '¿Quiénes somos?', 'url' => '/quienes-somos', 'location' => 'footer', 'order_index' => 1],
            ['label' => 'Política de Privacidad', 'url' => '/politica-de-privacidad', 'location' => 'footer', 'order_index' => 2],
            ['label' => 'Preguntas Frecuentes', 'url' => '/preguntas-frecuentes', 'location' => 'footer', 'order_index' => 3],
            ['label' => 'Términos y Condiciones', 'url' => '/terminos-y-condiciones', 'location' => 'footer', 'order_index' => 4],
        ];

        foreach ($menus as $menu) {
            \App\Models\Menu::create($menu);
        }
    }
}
