<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarouselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\CarouselSlide::create([
            'image_url' => 'https://images.unsplash.com/photo-1555421689-491a97ff2040?q=80&w=2070&auto=format&fit=crop',
            'title' => '¡Bienvenidos a Zona Compras!',
            'description' => 'Tu directorio comercial favorito en Encarnación.',
            'position' => 0,
        ]);
        \App\Models\CarouselSlide::create([
            'image_url' => 'https://images.unsplash.com/photo-1472851294608-062f824d29cc?q=80&w=2070&auto=format&fit=crop',
            'title' => 'Explora los mejores comercios',
            'description' => 'Encuentra todo lo que buscas en un solo lugar.',
            'position' => 1,
        ]);
    }
}
