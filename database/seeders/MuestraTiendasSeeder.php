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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MuestraTiendasSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'tienda@prueba.soteweb.com'],
            [
                'name' => 'Mario Demo Tienda',
                'password' => Hash::make('password123'),
                'role' => 'store_owner',
                'email_verified_at' => now(),
            ]
        );

        $plan = Plan::orderByDesc('price')->first() ?? Plan::first();

        // Zonas variadas de Encarnación e Itapúa
        $zones = [
            'centro' => Zone::firstOrCreate(['name' => 'Centro Encarnación'], ['city' => 'Encarnación', 'is_active' => true]),
            'circuito' => Zone::firstOrCreate(['name' => 'Circuito Comercial'], ['city' => 'Encarnación', 'is_active' => true]),
            'costanera' => Zone::firstOrCreate(['name' => 'Costanera'], ['city' => 'Encarnación', 'is_active' => true]),
            'san_pedro' => Zone::firstOrCreate(['name' => 'Barrio San Pedro'], ['city' => 'Encarnación', 'is_active' => true]),
            'cambyreta' => Zone::firstOrCreate(['name' => 'Cambyretá'], ['city' => 'Cambyretá', 'is_active' => true]),
        ];

        $storesData = [
            [
                'name' => 'Urbana Style Encarnación',
                'slug' => 'urbana-style-encarnacion',
                'category_name' => 'Moda y Ropa',
                'category_slug' => 'moda-y-ropa',
                'zone' => $zones['costanera'],
                'description' => 'Indumentaria urbana, denim, remeras de algodón premium y calzados deportivos para hombre y mujer.',
                'whatsapp' => '+595985112233',
                'email' => 'ventas@urbanastyle.com.py',
                'address' => 'Av. Costanera República del Paraguay 890, Encarnación',
                'hours' => 'Lunes a Sábado: 09:00 a 20:00 hs',
                'logo_code' => 'US',
                'logo_bg' => '#18181b',
                'logo_accent' => '#e11d48',
                'rating' => 4.8,
                'products' => [
                    ['name' => 'Remera Oversize Algodón Premium', 'category' => 'Ropa', 'brand' => 'Urbana', 'price' => 115000, 'stock' => 25, 'badge' => 'OVERSIZE', 'bg' => '#1f2937', 'accent' => '#e11d48', 'desc' => 'Algodón peinado 240g, corte relajado unisex. Talles S al XL.'],
                    ['name' => 'Jean Slim Fit Azul Clásico', 'category' => 'Ropa', 'brand' => 'Urbana', 'price' => 210000, 'stock' => 18, 'badge' => 'DENIM SLIM', 'bg' => '#1e3a5f', 'accent' => '#60a5fa', 'desc' => 'Denim elastizado de alta durabilidad, costuras reforzadas.'],
                    ['name' => 'Zapatillas Urbanas Running Pro', 'category' => 'Calzados', 'brand' => 'Stride', 'price' => 385000, 'stock' => 12, 'badge' => 'RUNNING PRO', 'bg' => '#111827', 'accent' => '#f97316', 'desc' => 'Suela liviana con amortiguación EVA, capellada respirable.'],
                    ['name' => 'Campera Bomber Impermeable', 'category' => 'Ropa', 'brand' => 'Urbana', 'price' => 295000, 'stock' => 9, 'badge' => 'BOMBER', 'bg' => '#27272a', 'accent' => '#a1a1aa', 'desc' => 'Rompeviento liviana con bolsillos con cierre y forro térmico.'],
                ],
            ],
            [
                'name' => 'Acorde Musical PY',
                'slug' => 'acorde-musical-py',
                'category_name' => 'Instrumentos Musicales',
                'category_slug' => 'instrumentos-musicales',
                'zone' => $zones['centro'],
                'description' => 'Guitarras, teclados, audio profesional, micrófonos y accesorios para músicos y estudios.',
                'whatsapp' => '+595981334455',
                'email' => 'hola@acordemusical.com.py',
                'address' => 'Calle Juan León Mallorquín 640, Centro Encarnación',
                'hours' => 'Lunes a Viernes: 08:30 a 18:30 hs · Sáb: 08:30 a 13:00 hs',
                'logo_code' => 'AM',
                'logo_bg' => '#1c1917',
                'logo_accent' => '#d97706',
                'rating' => 4.9,
                'products' => [
                    ['name' => 'Guitarra Acústica Yamaha F310', 'category' => 'Instrumentos', 'brand' => 'Yamaha', 'price' => 1450000, 'stock' => 6, 'badge' => 'YAMAHA F310', 'bg' => '#292524', 'accent' => '#d97706', 'desc' => 'Tapa de abeto, fondo y aros de meranti. Sonido brillante y cómodo para principiantes e intermedios.'],
                    ['name' => 'Teclado Casio CT-S300 61 Teclas', 'category' => 'Instrumentos', 'brand' => 'Casio', 'price' => 1690000, 'stock' => 5, 'badge' => 'CASIO 61T', 'bg' => '#18181b', 'accent' => '#f59e0b', 'desc' => '61 teclas sensibles al tacto, 400 tonos, conectividad USB-MIDI y diseño portátil.'],
                    ['name' => 'Micrófono Condensador Estudio USB', 'category' => 'Audio', 'brand' => 'Fifine', 'price' => 420000, 'stock' => 14, 'badge' => 'MIC STUDIO', 'bg' => '#0f172a', 'accent' => '#38bdf8', 'desc' => 'Ideal para grabación vocal, podcast y streaming con trípode y filtro antipop.'],
                    ['name' => 'Amplificador Guitarra 20W', 'category' => 'Instrumentos', 'brand' => 'Fender', 'price' => 1180000, 'stock' => 4, 'badge' => 'AMP 20W', 'bg' => '#171717', 'accent' => '#ef4444', 'desc' => 'Canal limpio y overdrive, ecualizador de 3 bandas y salida de auriculares.'],
                ],
            ],
            [
                'name' => 'CellPoint Paraguay',
                'slug' => 'cellpoint-paraguay',
                'category_name' => 'Telefonía y Celulares',
                'category_slug' => 'telefonia-y-celulares',
                'zone' => $zones['circuito'],
                'description' => 'Smartphones originales sellados, accesorios Apple/Samsung/Xiaomi y servicio técnico en el acto.',
                'whatsapp' => '+595971445566',
                'email' => 'ventas@cellpoint.com.py',
                'address' => 'Circuito Comercial, Shopping Plaza Local 42, Encarnación',
                'hours' => 'Lunes a Sábado: 07:30 a 17:30 hs',
                'logo_code' => 'CP',
                'logo_bg' => '#0f172a',
                'logo_accent' => '#06b6d4',
                'rating' => 4.8,
                'products' => [
                    ['name' => 'iPhone 15 128GB Negro', 'category' => 'Celulares', 'brand' => 'Apple', 'price' => 6790000, 'stock' => 7, 'badge' => 'IPHONE 15', 'bg' => '#18181b', 'accent' => '#ef4444', 'desc' => 'Nuevo sellado en caja con garantía oficial de 1 año.'],
                    ['name' => 'Xiaomi Redmi Note 13 Pro 256GB', 'category' => 'Celulares', 'brand' => 'Xiaomi', 'price' => 2150000, 'stock' => 20, 'badge' => 'NOTE 13 PRO', 'bg' => '#1e293b', 'accent' => '#06b6d4', 'desc' => 'Cámara 200MP, pantalla AMOLED 120Hz, 8GB RAM y carga turbo 67W.'],
                    ['name' => 'Motorola Edge 50 Fusion 256GB', 'category' => 'Celulares', 'brand' => 'Motorola', 'price' => 2590000, 'stock' => 11, 'badge' => 'EDGE 50', 'bg' => '#172554', 'accent' => '#3b82f6', 'desc' => 'Pantalla curva pOLED, resistencia al agua IP68 y carga rápida 68W.'],
                    ['name' => 'Cargador Rápido USB-C 25W Original', 'category' => 'Celulares', 'brand' => 'Samsung', 'price' => 145000, 'stock' => 35, 'badge' => 'CARGADOR 25W', 'bg' => '#1f2937', 'accent' => '#10b981', 'desc' => 'Carga súper rápida compatible con USB-C PD, incluye cable de 1 metro.'],
                ],
            ],
            [
                'name' => 'HogarPlus Itapúa',
                'slug' => 'hogarplus-itapua',
                'category_name' => 'Electrodomésticos y Hogar',
                'category_slug' => 'electrodomesticos-y-hogar',
                'zone' => $zones['san_pedro'],
                'description' => 'Climatización, pequeños electrodomésticos y equipamiento para tu cocina y hogar con entrega en el día.',
                'whatsapp' => '+595982667788',
                'email' => 'info@hogarplus.com.py',
                'address' => 'Av. Víctor Matiauda 2150, Barrio San Pedro, Encarnación',
                'hours' => 'Lunes a Sábado: 08:00 a 18:30 hs',
                'logo_code' => 'HP',
                'logo_bg' => '#1e293b',
                'logo_accent' => '#10b981',
                'rating' => 4.7,
                'products' => [
                    ['name' => 'Aire Acondicionado Split 12.000 BTU', 'category' => 'Hogar', 'brand' => 'Midea', 'price' => 2490000, 'stock' => 10, 'badge' => 'SPLIT 12000', 'bg' => '#0f172a', 'accent' => '#10b981', 'desc' => 'Frío/Calor eficiente, gas ecológico R410A, bajo nivel de ruido y control remoto.'],
                    ['name' => 'Freidora de Aire Digital 5.5L', 'category' => 'Hogar', 'brand' => 'Tokyo', 'price' => 485000, 'stock' => 16, 'badge' => 'AIR FRYER', 'bg' => '#18181b', 'accent' => '#f59e0b', 'desc' => 'Panel táctil LED con 8 programas automáticos y canasta antiadherente desmontable.'],
                    ['name' => 'Cafetera Express Acero Inox 15 Bar', 'category' => 'Hogar', 'brand' => 'Oster', 'price' => 890000, 'stock' => 8, 'badge' => 'EXPRESS 15B', 'bg' => '#292524', 'accent' => '#ea580c', 'desc' => 'Bomba italiana de 15 bares y espumador de leche para capuchinos y lattes.'],
                    ['name' => 'Licuadora Vaso de Vidrio 600W', 'category' => 'Hogar', 'brand' => 'Oster', 'price' => 340000, 'stock' => 19, 'badge' => 'LICUADORA', 'bg' => '#1f2937', 'accent' => '#22c55e', 'desc' => 'Cuchilla trituradora de hielo, 2 velocidades + pulso y vaso resistente de 1.25L.'],
                ],
            ],
            [
                'name' => 'FitZone Deportes',
                'slug' => 'fitzone-deportes',
                'category_name' => 'Deportes y Fitness',
                'category_slug' => 'deportes-y-fitness',
                'zone' => $zones['cambyreta'],
                'description' => 'Bicicletas, equipamiento de gimnasio en casa, fútbol, running y accesorios deportivos.',
                'whatsapp' => '+595986778899',
                'email' => 'ventas@fitzone.com.py',
                'address' => 'Ruta 14 Km 4, Cambyretá, Itapúa',
                'hours' => 'Lunes a Sábado: 08:00 a 19:00 hs',
                'logo_code' => 'FZ',
                'logo_bg' => '#14532d',
                'logo_accent' => '#4ade80',
                'rating' => 4.8,
                'products' => [
                    ['name' => 'Bicicleta Mountain Bike Aro 29', 'category' => 'Deportes', 'brand' => 'Caloi', 'price' => 1890000, 'stock' => 5, 'badge' => 'MTB ARO 29', 'bg' => '#14532d', 'accent' => '#4ade80', 'desc' => 'Cuadro de aluminio liviano, 21 velocidades Shimano y frenos a disco mecánicos.'],
                    ['name' => 'Par de Mancuernas Hexagonales 10kg', 'category' => 'Deportes', 'brand' => 'ProFit', 'price' => 310000, 'stock' => 14, 'badge' => '2x 10KG', 'bg' => '#18181b', 'accent' => '#22c55e', 'desc' => 'Recubiertas en caucho protector, agarre cromado antideslizante.'],
                    ['name' => 'Pelota de Fútbol Oficial N5', 'category' => 'Deportes', 'brand' => 'Penalty', 'price' => 185000, 'stock' => 22, 'badge' => 'FUTBOL N5', 'bg' => '#0f172a', 'accent' => '#38bdf8', 'desc' => 'Termosellada sin costuras, alta precisión para cancha sintética y césped natural.'],
                    ['name' => 'Mochila Deportiva Impermeable 35L', 'category' => 'Deportes', 'brand' => 'ProFit', 'price' => 195000, 'stock' => 17, 'badge' => 'MOCHILA 35L', 'bg' => '#1e293b', 'accent' => '#f97316', 'desc' => 'Compartimento independiente para calzados y bolsillo térmico lateral.'],
                ],
            ],
        ];

        $totalProducts = 0;

        foreach ($storesData as $sData) {
            $category = StoreCategory::firstOrCreate(
                ['slug' => $sData['category_slug']],
                ['name' => $sData['category_name'], 'is_active' => true]
            );

            $logoPath = $this->createSvgImage(
                "demo-stores/{$sData['slug']}-logo.svg",
                $sData['logo_code'],
                $sData['category_name'],
                $sData['logo_bg'],
                $sData['logo_accent']
            );

            $store = Store::updateOrCreate(
                ['slug' => $sData['slug']],
                [
                    'owner_id' => $owner->id,
                    'name' => $sData['name'],
                    'description' => $sData['description'],
                    'logo' => $logoPath,
                    'is_featured' => true,
                    'is_demo' => true,
                    'rating' => $sData['rating'],
                    'status' => 'approved',
                    'is_suspended' => false,
                    'category_id' => $category->id,
                    'zone_id' => $sData['zone']->id,
                    'plan_id' => $plan?->id,
                    'subscription_expires_at' => now()->addYear(),
                ]
            );

            StoreContact::updateOrCreate(
                ['store_id' => $store->id],
                [
                    'whatsapp' => $sData['whatsapp'],
                    'contact_number' => $sData['whatsapp'],
                    'contact_email' => $sData['email'],
                ]
            );

            StoreLocation::updateOrCreate(
                ['store_id' => $store->id],
                [
                    'address' => $sData['address'],
                    'hours_text' => $sData['hours'],
                ]
            );

            foreach ($sData['products'] as $pData) {
                $slug = Str::slug($pData['name']);
                $imagePath = $this->createSvgImage(
                    "demo-products/{$slug}.svg",
                    $pData['badge'],
                    $pData['brand'] . ' · ' . $pData['category'],
                    $pData['bg'],
                    $pData['accent']
                );

                $master = MasterProduct::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $pData['name'],
                        'category' => $pData['category'],
                        'brand' => $pData['brand'],
                        'description' => $pData['desc'],
                        'image_path' => $imagePath,
                    ]
                );

                Product::updateOrCreate(
                    ['store_id' => $store->id, 'name' => $pData['name']],
                    [
                        'master_product_id' => $master->id,
                        'slug' => $slug,
                        'price' => $pData['price'],
                        'category' => $pData['category'],
                        'stock' => $pData['stock'],
                        'description' => $pData['desc'],
                    ]
                );

                ProductImage::updateOrCreate(
                    ['store_id' => $store->id, 'product_name' => $pData['name']],
                    ['image_path' => $imagePath]
                );

                $totalProducts++;
            }
        }

        // Corregir automáticamente erratas comunes de categoría en productos de prueba (ej. "Comestico" -> "Cosmético")
        Product::whereIn('category', ['Comestico', 'COMESTICO', 'comestico'])->update(['category' => 'Cosmético']);
        MasterProduct::whereIn('category', ['Comestico', 'COMESTICO', 'comestico'])->update(['category' => 'Cosmético']);
        foreach (Store::whereNotNull('price_list_csv_path')->get() as $csvStore) {
            if (Storage::disk('public')->exists($csvStore->price_list_csv_path)) {
                $rawCsv = Storage::disk('public')->get($csvStore->price_list_csv_path);
                $fixedCsv = str_ireplace(';Comestico;', ';Cosmético;', str_ireplace(',Comestico,', ',Cosmético,', $rawCsv));
                if ($fixedCsv !== $rawCsv) {
                    Storage::disk('public')->put($csvStore->price_list_csv_path, $fixedCsv);
                }
            }
        }

        // Actualizar también imágenes SVG oscuras previas de demo-products/ al nuevo estilo luminoso de estudio
        foreach (MasterProduct::where('image_path', 'like', 'demo-products/%.svg')->get() as $existingMaster) {
            $shortTitle = mb_strtoupper(Str::limit($existingMaster->name, 16, ''));
            $sub = trim(($existingMaster->brand ? $existingMaster->brand . ' · ' : '') . ($existingMaster->category ?: 'General'));
            $this->createSvgImage($existingMaster->image_path, $shortTitle, $sub, '#f8fafc', '#dc2626');
        }

        Cache::forget('home_product_categories');
        Cache::forget('home_global_stats');

        if ($this->command) {
            $this->command->info("5 tiendas de muestra creadas/actualizadas con {$totalProducts} productos e ilustraciones limpias de estudio.");
        }
    }

    private function createSvgImage(
        string $relativePath,
        string $title,
        string $subtitle,
        string $bgColor,
        string $accentColor
    ): string {
        $safeTitle = htmlspecialchars($title, ENT_XML1, 'UTF-8');
        $safeSub = htmlspecialchars($subtitle, ENT_XML1, 'UTF-8');
        $lower = mb_strtolower($title . ' ' . $subtitle);

        // Ícono vectorial minimalista (línea limpia editorial, sin emojis) según rubro
        $iconMarkup = match (true) {
            str_contains($lower, 'celul') || str_contains($lower, 'iphone') || str_contains($lower, 'note') || str_contains($lower, 'edge') || str_contains($lower, 'galaxy') =>
                '<rect x="330" y="140" width="140" height="240" rx="22" fill="#ffffff" stroke="' . $accentColor . '" stroke-width="10"/><line x1="382" y1="168" x2="418" y2="168" stroke="#94a3b8" stroke-width="8" stroke-linecap="round"/><circle cx="400" cy="348" r="8" fill="' . $accentColor . '"/>',
            str_contains($lower, 'instrum') || str_contains($lower, 'yamaha') || str_contains($lower, 'casio') || str_contains($lower, 'amp') || str_contains($lower, 'audio') || str_contains($lower, 'jbl') || str_contains($lower, 'mic') =>
                '<circle cx="400" cy="260" r="95" fill="#ffffff" stroke="' . $accentColor . '" stroke-width="10"/><circle cx="400" cy="260" r="36" fill="none" stroke="#0f172a" stroke-width="8"/><line x1="400" y1="165" x2="400" y2="135" stroke="' . $accentColor . '" stroke-width="10" stroke-linecap="round"/>',
            str_contains($lower, 'ropa') || str_contains($lower, 'oversize') || str_contains($lower, 'denim') || str_contains($lower, 'bomber') || str_contains($lower, 'calzad') || str_contains($lower, 'running') =>
                '<path d="M325 180 L365 155 L435 155 L475 180 L505 230 L465 255 L450 225 L450 365 L350 365 L350 225 L335 255 L295 230 Z" fill="#ffffff" stroke="' . $accentColor . '" stroke-width="10" stroke-linejoin="round"/>',
            str_contains($lower, 'hogar') || str_contains($lower, 'split') || str_contains($lower, 'fryer') || str_contains($lower, 'express') || str_contains($lower, 'licuadora') =>
                '<rect x="305" y="165" width="190" height="190" rx="26" fill="#ffffff" stroke="' . $accentColor . '" stroke-width="10"/><circle cx="400" cy="265" r="46" fill="none" stroke="#0f172a" stroke-width="8"/><circle cx="456" cy="200" r="8" fill="' . $accentColor . '"/>',
            str_contains($lower, 'deport') || str_contains($lower, 'mtb') || str_contains($lower, '10kg') || str_contains($lower, 'futbol') || str_contains($lower, 'mochila') =>
                '<circle cx="400" cy="260" r="96" fill="#ffffff" stroke="' . $accentColor . '" stroke-width="10"/><path d="M332 260 H468 M400 192 V328" stroke="#0f172a" stroke-width="8" stroke-linecap="round"/>',
            str_contains($lower, 'perfum') || str_contains($lower, 'cosm') || str_contains($lower, 'sauvage') =>
                '<rect x="335" y="200" width="130" height="165" rx="20" fill="#ffffff" stroke="' . $accentColor . '" stroke-width="10"/><rect x="375" y="155" width="50" height="45" rx="6" fill="none" stroke="#0f172a" stroke-width="8"/><line x1="360" y1="155" x2="440" y2="155" stroke="' . $accentColor . '" stroke-width="10" stroke-linecap="round"/>',
            default =>
                '<rect x="310" y="175" width="180" height="160" rx="20" fill="#ffffff" stroke="' . $accentColor . '" stroke-width="10"/><path d="M355 245 L390 280 L450 220" fill="none" stroke="#0f172a" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>',
        };

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">
  <defs>
    <linearGradient id="studio" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#ffffff"/>
      <stop offset="100%" stop-color="#f1f5f9"/>
    </linearGradient>
  </defs>
  <rect width="800" height="800" fill="url(#studio)"/>
  <circle cx="400" cy="260" r="175" fill="{$accentColor}" fill-opacity="0.09"/>
  {$iconMarkup}
  <text x="400" y="520" fill="#0f172a" font-family="Arial, Helvetica, sans-serif" font-size="46" font-weight="700" text-anchor="middle" letter-spacing="1.5">{$safeTitle}</text>
  <text x="400" y="575" fill="#64748b" font-family="Arial, Helvetica, sans-serif" font-size="25" font-weight="600" text-anchor="middle" letter-spacing="1.5">{$safeSub}</text>
  <rect x="340" y="625" width="120" height="6" rx="3" fill="{$accentColor}" fill-opacity="0.75"/>
</svg>
SVG;

        Storage::disk('public')->put($relativePath, $svg);

        return $relativePath;
    }
}
