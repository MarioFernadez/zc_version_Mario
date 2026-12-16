<?php

namespace Database\Seeders;

use App\Models\MasterProduct;
use App\Models\Plan;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\StoreContact;
use App\Models\StoreLocation;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PruebaDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Asegurar categorías, zonas y planes base
        $this->call([
            StoreMetaDataSeeder::class,
            PlanSeeder::class,
        ]);

        // Asegurar al menos una categoría y dos zonas activas
        $catElectronica = StoreCategory::firstOrCreate(
            ['slug' => 'electronica'],
            ['name' => 'Electrónica', 'icon' => '📱', 'is_active' => true]
        );
        $zoneCentro = Zone::firstOrCreate(
            ['name' => 'Centro Encarnación'],
            ['city' => 'Encarnación', 'is_active' => true]
        );
        $zoneCircuito = Zone::firstOrCreate(
            ['name' => 'Circuito Comercial'],
            ['city' => 'Encarnación', 'is_active' => true]
        );
        $plan = Plan::orderByDesc('price')->first() ?? Plan::first();

        // 2. Asegurar usuario admin verificado
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 3. Crear cuenta de empresa/tienda de prueba (ya verificada)
        $owner = User::updateOrCreate(
            ['email' => 'tienda@prueba.soteweb.com'],
            [
                'name' => 'Mario Demo Tienda',
                'password' => Hash::make('password123'),
                'role' => 'store_owner',
                'email_verified_at' => now(),
            ]
        );

        // 4. Generar logotipos SVG limpios en storage/app/public/demo-stores/
        $logoTechZone = $this->createSvgImage(
            'demo-stores/techzone-logo.svg',
            'TZ',
            'TechZone',
            '#111827',
            '#dc2626'
        );
        $logoMegaShop = $this->createSvgImage(
            'demo-stores/megashop-logo.svg',
            'MS',
            'MegaShop',
            '#0f172a',
            '#2563eb'
        );

        // 5. Crear 2 empresas aprobadas y destacadas (para que funcione también el comparador)
        $store1 = Store::updateOrCreate(
            ['slug' => 'techzone-encarnacion'],
            [
                'owner_id' => $owner->id,
                'name' => 'TechZone Encarnación',
                'description' => 'Tecnología, smartphones, gaming y perfumes originales con garantía real en Encarnación, Paraguay.',
                'logo' => $logoTechZone,
                'is_featured' => true,
                'is_demo' => false,
                'rating' => 4.9,
                'status' => 'approved',
                'is_suspended' => false,
                'category_id' => $catElectronica->id,
                'zone_id' => $zoneCentro->id,
                'plan_id' => $plan?->id,
                'subscription_expires_at' => now()->addYear(),
            ]
        );

        StoreContact::updateOrCreate(
            ['store_id' => $store1->id],
            [
                'whatsapp' => '+595981762444',
                'contact_number' => '+595 981 762 444',
                'contact_email' => 'ventas@techzone.com.py',
            ]
        );

        StoreLocation::updateOrCreate(
            ['store_id' => $store1->id],
            [
                'address' => 'Av. Mariscal Estigarribia 1450, Encarnación, Paraguay',
                'hours_text' => 'Lunes a Sábado: 08:00 a 19:00 hs',
            ]
        );

        $store2 = Store::updateOrCreate(
            ['slug' => 'megashop-paraguay'],
            [
                'owner_id' => $owner->id,
                'name' => 'MegaShop Paraguay',
                'description' => 'Ofertas diarias en celulares, consolas, notebooks y audio con envío a todo el país.',
                'logo' => $logoMegaShop,
                'is_featured' => true,
                'is_demo' => false,
                'rating' => 4.7,
                'status' => 'approved',
                'is_suspended' => false,
                'category_id' => $catElectronica->id,
                'zone_id' => $zoneCircuito->id,
                'plan_id' => $plan?->id,
                'subscription_expires_at' => now()->addYear(),
            ]
        );

        StoreContact::updateOrCreate(
            ['store_id' => $store2->id],
            [
                'whatsapp' => '+595981555123',
                'contact_number' => '+595 981 555 123',
                'contact_email' => 'contacto@megashop.com.py',
            ]
        );

        StoreLocation::updateOrCreate(
            ['store_id' => $store2->id],
            [
                'address' => 'Circuito Comercial, Galería Central Local 18, Encarnación',
                'hours_text' => 'Lunes a Sábado: 07:30 a 18:00 hs',
            ]
        );

        // 6. Catálogo de productos en Guaraníes (PYG) con imágenes SVG generadas
        $catalog = [
            [
                'name' => 'iPhone 15 128GB Negro',
                'category' => 'Celulares',
                'brand' => 'Apple',
                'price_store1' => 6850000,
                'price_store2' => 7050000,
                'description' => 'Pantalla Super Retina XDR 6.1", chip A16 Bionic, cámara de 48MP y USB-C. Nuevo sellado con garantía.',
                'badge' => 'IPHONE 15',
                'bg' => '#18181b',
                'accent' => '#ef4444',
            ],
            [
                'name' => 'Samsung Galaxy S24 256GB',
                'category' => 'Celulares',
                'brand' => 'Samsung',
                'price_store1' => 5990000,
                'price_store2' => null,
                'description' => 'Galaxy AI, pantalla Dynamic AMOLED 2X de 120Hz, 256GB de almacenamiento y carga rápida.',
                'badge' => 'GALAXY S24',
                'bg' => '#0f172a',
                'accent' => '#3b82f6',
            ],
            [
                'name' => 'AirPods Pro 2da Generación',
                'category' => 'Audio',
                'brand' => 'Apple',
                'price_store1' => 1850000,
                'price_store2' => 1790000,
                'description' => 'Cancelación activa de ruido, estuche MagSafe USB-C y audio espacial personalizado.',
                'badge' => 'AIRPODS PRO',
                'bg' => '#1f2937',
                'accent' => '#10b981',
            ],
            [
                'name' => 'PlayStation 5 Slim 1TB',
                'category' => 'Gaming',
                'brand' => 'Sony',
                'price_store1' => 4350000,
                'price_store2' => 4490000,
                'description' => 'Edición Slim con lectora de discos, SSD ultrarrápido de 1TB y control DualSense.',
                'badge' => 'PS5 SLIM',
                'bg' => '#172554',
                'accent' => '#60a5fa',
            ],
            [
                'name' => 'Notebook Lenovo IdeaPad 15 i5',
                'category' => 'Informática',
                'brand' => 'Lenovo',
                'price_store1' => 4290000,
                'price_store2' => null,
                'description' => 'Intel Core i5, 16GB RAM, SSD 512GB NVMe, pantalla 15.6" Full HD. Ideal para trabajo y estudio.',
                'badge' => 'LENOVO i5',
                'bg' => '#1e293b',
                'accent' => '#f59e0b',
            ],
            [
                'name' => 'Smart TV Samsung 55 4K UHD',
                'category' => 'Televisores',
                'brand' => 'Samsung',
                'price_store1' => 3790000,
                'price_store2' => null,
                'description' => 'Crystal UHD 4K, HDR10+, Tizen Smart TV con apps de streaming integradas.',
                'badge' => 'TV 55" 4K',
                'bg' => '#09090b',
                'accent' => '#8b5cf6',
            ],
            [
                'name' => 'Perfume Dior Sauvage EDP 100ml',
                'category' => 'Perfumería',
                'brand' => 'Dior',
                'price_store1' => 980000,
                'price_store2' => 945000,
                'description' => 'Eau de Parfum 100ml original sellado. Fragancia fresca y amaderada de larga duración.',
                'badge' => 'SAUVAGE EDP',
                'bg' => '#1c1917',
                'accent' => '#d97706',
            ],
            [
                'name' => 'Auriculares JBL Tune 520BT',
                'category' => 'Audio',
                'brand' => 'JBL',
                'price_store1' => 365000,
                'price_store2' => null,
                'description' => 'Bluetooth 5.3, sonido JBL Pure Bass y hasta 57 horas de batería continua.',
                'badge' => 'JBL 520BT',
                'bg' => '#27272a',
                'accent' => '#f97316',
            ],
        ];

        foreach ($catalog as $item) {
            $slug = Str::slug($item['name']);
            $imagePath = $this->createSvgImage(
                "demo-products/{$slug}.svg",
                $item['badge'],
                $item['brand'] . ' · ' . $item['category'],
                $item['bg'],
                $item['accent']
            );

            $master = MasterProduct::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'brand' => $item['brand'],
                    'description' => $item['description'],
                    'image_path' => $imagePath,
                ]
            );

            // Producto en Tienda 1
            Product::updateOrCreate(
                ['store_id' => $store1->id, 'name' => $item['name']],
                [
                    'master_product_id' => $master->id,
                    'slug' => $slug,
                    'price' => $item['price_store1'],
                    'category' => $item['category'],
                    'stock' => 15,
                    'description' => $item['description'],
                ]
            );

            ProductImage::updateOrCreate(
                ['store_id' => $store1->id, 'product_name' => $item['name']],
                ['image_path' => $imagePath]
            );

            // Producto en Tienda 2 (para comparar precios entre tiendas)
            if ($item['price_store2'] !== null) {
                Product::updateOrCreate(
                    ['store_id' => $store2->id, 'name' => $item['name']],
                    [
                        'master_product_id' => $master->id,
                        'slug' => $slug,
                        'price' => $item['price_store2'],
                        'category' => $item['category'],
                        'stock' => 8,
                        'description' => $item['description'],
                    ]
                );

                ProductImage::updateOrCreate(
                    ['store_id' => $store2->id, 'product_name' => $item['name']],
                    ['image_path' => $imagePath]
                );
            }
        }

        // 7. Carrusel principal (mismas imágenes oficiales de zc.soteweb.com) + barra superior
        \App\Models\CarouselSlide::updateOrCreate(
            ['position' => 0],
            [
                'image_url' => '/images/carousel/slide-1.jpg',
                'title' => 'En Encarnación',
                'description' => 'Tu directorio de Compras',
                'link' => '',
                'is_active' => true,
            ]
        );
        \App\Models\CarouselSlide::updateOrCreate(
            ['position' => 1],
            [
                'image_url' => '/images/carousel/slide-2.jpg',
                'title' => '',
                'description' => '',
                'link' => '',
                'is_active' => true,
            ]
        );

        \App\Models\Setting::updateOrCreate(['key' => 'top_message_active'], ['value' => 'on']);
        \App\Models\Setting::updateOrCreate(
            ['key' => 'top_message_text'],
            ['value' => 'LLEVANDO EL COMERCIO Y TURISMO DE ENCARNACIÓN AL MUNDO DIGITAL. UNITE YA, ES GRATIS!']
        );

        \Illuminate\Support\Facades\Cache::forget('home_active_slides');
        \Illuminate\Support\Facades\Cache::forget('global_settings');

        if ($this->command) {
            $this->command->info('Datos de prueba cargados con éxito:');
            $this->command->info(' - Cuenta Tienda: tienda@prueba.soteweb.com / password123');
            $this->command->info(' - Cuenta Admin:  admin@admin.com / password');
            $this->command->info(' - 2 Tiendas aprobadas y 12 ofertas con imágenes generadas.');
        }
    }

    /**
     * Genera una imagen SVG limpia y nítida en el disco público de Laravel.
     */
    private function createSvgImage(
        string $relativePath,
        string $title,
        string $subtitle,
        string $bgColor,
        string $accentColor
    ): string {
        $safeTitle = htmlspecialchars($title, ENT_XML1, 'UTF-8');
        $safeSub = htmlspecialchars($subtitle, ENT_XML1, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$bgColor}"/>
      <stop offset="100%" stop-color="#09090b"/>
    </linearGradient>
  </defs>
  <rect width="800" height="800" fill="url(#g)"/>
  <rect x="48" y="48" width="704" height="704" fill="none" stroke="{$accentColor}" stroke-width="4" stroke-opacity="0.6"/>
  <rect x="310" y="220" width="180" height="12" fill="{$accentColor}"/>
  <text x="400" y="395" fill="#ffffff" font-family="Arial, Helvetica, sans-serif" font-size="64" font-weight="700" text-anchor="middle" letter-spacing="3">{$safeTitle}</text>
  <text x="400" y="465" fill="#d4d4d8" font-family="Arial, Helvetica, sans-serif" font-size="28" font-weight="500" text-anchor="middle" letter-spacing="2">{$safeSub}</text>
  <text x="400" y="680" fill="{$accentColor}" font-family="monospace" font-size="22" font-weight="700" text-anchor="middle" letter-spacing="4">ZONACOMPRAS · PARAGUAY</text>
</svg>
SVG;

        Storage::disk('public')->put($relativePath, $svg);

        return $relativePath;
    }
}
