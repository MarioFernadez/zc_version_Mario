<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Plan::updateOrCreate(
            ['slug' => 'gratis'],
            [
                'name' => 'Gratuito',
                'description' => 'Ideal para empezar. Hasta 30 productos en el marketplace.',
                'price' => 0,
                'product_limit' => 30,
                'has_api_sync' => false,
            ]
        );

        \App\Models\Plan::updateOrCreate(
            ['slug' => 'premium'],
            [
                'name' => 'Premium Marketplace',
                'description' => 'Carga masiva para negocios medianos. Hasta 500 productos.',
                'price' => 150000, // Ejemplo GS.
                'product_limit' => 500,
                'has_api_sync' => false,
            ]
        );

        \App\Models\Plan::updateOrCreate(
            ['slug' => 'pos-sync'],
            [
                'name' => 'Marketplace + POS Sync',
                'description' => 'Sincronización automática ilimitada con tu sistema de ventas POS.',
                'price' => 300000, // Ejemplo GS.
                'product_limit' => 0, // Ilimitado
                'has_api_sync' => true,
            ]
        );
    }
}
