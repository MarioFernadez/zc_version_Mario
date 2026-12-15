<?php

namespace App\Services;

use App\Models\PaymentMethod;
use App\Models\Plan;
use App\Models\Product;
use App\Models\ShippingDestination;
use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\StoreContact;
use App\Models\StoreLocation;
use App\Models\User;
use App\Models\Zone;
use Database\Seeders\PlanSeeder;
use Database\Seeders\StoreMetaDataSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoDataService
{
    public const DEMO_OWNER_EMAIL = 'demo@zonacompras.com.py';

    /**
     * Categorías con íconos y paletas visuales para generar logos y portadas SVG.
     */
    public const CATEGORY_DEFINITIONS = [
        'electronica'       => ['name' => 'Electrónica',        'icon' => '🔌', 'c1' => '#4f46e5', 'c2' => '#06b6d4'],
        'alimentos'         => ['name' => 'Alimentos',          'icon' => '🛒', 'c1' => '#059669', 'c2' => '#84cc16'],
        'gastronomia'       => ['name' => 'Gastronomía',        'icon' => '🍽️', 'c1' => '#ea580c', 'c2' => '#f59e0b'],
        'ropa'              => ['name' => 'Ropa',               'icon' => '👕', 'c1' => '#db2777', 'c2' => '#8b5cf6'],
        'calzado'           => ['name' => 'Calzado',            'icon' => '👟', 'c1' => '#0f172a', 'c2' => '#3b82f6'],
        'hogar'             => ['name' => 'Hogar',              'icon' => '🏠', 'c1' => '#0d9488', 'c2' => '#14b8a6'],
        'ferreteria'        => ['name' => 'Ferretería',         'icon' => '🛠️', 'c1' => '#b45309', 'c2' => '#f97316'],
        'salud'             => ['name' => 'Salud',              'icon' => '🏥', 'c1' => '#0284c7', 'c2' => '#10b981'],
        'deportes'          => ['name' => 'Deportes',           'icon' => '⚽', 'c1' => '#16a34a', 'c2' => '#2563eb'],
        'libreria'          => ['name' => 'Librería',           'icon' => '📚', 'c1' => '#7c3aed', 'c2' => '#ec4899'],
        'jugueteria'        => ['name' => 'Juguetería',         'icon' => '🧸', 'c1' => '#e11d48', 'c2' => '#facc15'],
        'motor'             => ['name' => 'Motor',              'icon' => '🚗', 'c1' => '#dc2626', 'c2' => '#334155'],
        'belleza-y-joyeria' => ['name' => 'Belleza y Joyería',  'icon' => '💎', 'c1' => '#9333ea', 'c2' => '#f43f5e'],
        'mascotas'          => ['name' => 'Mascotas',           'icon' => '🐾', 'c1' => '#15803d', 'c2' => '#f59e0b'],
        'turismo-y-hoteles' => ['name' => 'Turismo y Hoteles',  'icon' => '🏨', 'c1' => '#0369a1', 'c2' => '#06b6d4'],
        'contabilidad'      => ['name' => 'Contabilidad',       'icon' => '📊', 'c1' => '#1e3a8a', 'c2' => '#475569'],
        'inmobiliaria'      => ['name' => 'Inmobiliaria',       'icon' => '🏢', 'c1' => '#0f766e', 'c2' => '#1d4ed8'],
    ];

    /**
     * Categorías agregadas específicamente por la demo (para limpieza opcional).
     */
    public const DEMO_ADDED_CATEGORIES = [
        'gastronomia',
        'ferreteria',
        'belleza-y-joyeria',
        'mascotas',
        'turismo-y-hoteles',
        'inmobiliaria',
    ];

    /**
     * Zonas agregadas específicamente por la demo (para limpieza opcional).
     */
    public const DEMO_ADDED_ZONES = [
        'Shopping Costanera',
        'Barrio Pacú Cuá / Ruta 1',
    ];

    /**
     * Carga o actualiza los 100 negocios de muestra de Encarnación de forma idempotente.
     */
    public function seed(): array
    {
        $datasetPath = database_path('seeders/data/encarnacion_demo_stores.php');
        $businesses = require $datasetPath;

        // 1. Asegurar catálogos base (útil al subir a un VPS nuevo)
        if (PaymentMethod::count() === 0 || ShippingDestination::count() === 0) {
            (new StoreMetaDataSeeder())->run();
        }
        if (Plan::count() === 0) {
            (new PlanSeeder())->run();
        }

        $paymentMethods = PaymentMethod::pluck('id', 'name')->toArray();
        $shippingDestinations = ShippingDestination::pluck('id', 'country')->toArray();

        $freePlan = Plan::orderBy('price', 'asc')->first();
        $premiumPlan = Plan::where('slug', 'premium')->first() ?? Plan::orderBy('price', 'desc')->first() ?? $freePlan;

        // 2. Asegurar categorías
        $categoryIds = [];
        foreach (self::CATEGORY_DEFINITIONS as $slug => $meta) {
            $category = StoreCategory::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $meta['name'],
                    'icon' => $meta['icon'],
                    'is_active' => true,
                ]
            );

            if (empty($category->icon)) {
                $category->icon = $meta['icon'];
                $category->save();
            }

            $categoryIds[$slug] = $category->id;
        }

        // 3. Asegurar zonas de Encarnación
        $zoneNames = array_unique(array_column($businesses, 'zone'));
        $zoneIds = [];
        foreach ($zoneNames as $zoneName) {
            $zone = Zone::firstOrCreate(
                ['name' => $zoneName],
                [
                    'city' => 'Encarnación',
                    'is_active' => true,
                ]
            );
            $zoneIds[$zoneName] = $zone->id;
        }

        // 4. Usuario propietario dedicado para tiendas de muestra
        $demoUser = User::firstOrCreate(
            ['email' => self::DEMO_OWNER_EMAIL],
            [
                'name' => 'Muestra Comercial Encarnación',
                'password' => Hash::make(Str::random(32)),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $disk = Storage::disk('public');
        $disk->makeDirectory('logos/demo');
        $disk->makeDirectory('covers/demo');

        $created = 0;
        $updated = 0;
        $productsCount = 0;

        DB::transaction(function () use (
            $businesses,
            $categoryIds,
            $zoneIds,
            $paymentMethods,
            $shippingDestinations,
            $freePlan,
            $premiumPlan,
            $demoUser,
            $disk,
            &$created,
            &$updated,
            &$productsCount
        ) {
            foreach ($businesses as $index => $item) {
                $baseSlug = Str::slug($item['name']);

                // Evitar colisión con tiendas reales existentes
                $existingReal = Store::where('slug', $baseSlug)->where('is_demo', false)->exists();
                $slug = $existingReal ? $baseSlug . '-muestra' : $baseSlug;

                $catSlug = $item['category'];
                $catMeta = self::CATEGORY_DEFINITIONS[$catSlug] ?? ['name' => 'Comercio', 'icon' => '🏪', 'c1' => '#4f46e5', 'c2' => '#06b6d4'];

                // Generar logo y portada SVG limpios
                $logoPath = "logos/demo/{$slug}.svg";
                $coverPath = "covers/demo/{$slug}.svg";

                $disk->put($logoPath, $this->buildLogoSvg($item['name'], $catMeta['name'], $catMeta['c1'], $catMeta['c2']));
                $disk->put($coverPath, $this->buildCoverSvg($item['name'], $item['zone'], $catMeta['name'], $catMeta['c1'], $catMeta['c2']));

                $isFeatured = (bool) ($item['featured'] ?? false);

                $store = Store::where('slug', $slug)->where('is_demo', true)->first();

                $storeAttributes = [
                    'owner_id' => $demoUser->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => $item['description'],
                    'logo' => $logoPath,
                    'cover_image' => $coverPath,
                    'is_featured' => $isFeatured,
                    'is_demo' => true,
                    'rating' => $item['rating'] ?? 4.6,
                    'status' => 'approved',
                    'category_id' => $categoryIds[$catSlug] ?? null,
                    'zone_id' => $zoneIds[$item['zone']] ?? null,
                    'plan_id' => $isFeatured ? $premiumPlan?->id : $freePlan?->id,
                    'subscription_expires_at' => now()->addYear(),
                    'is_suspended' => false,
                ];

                if ($store) {
                    $store->update($storeAttributes);
                    $updated++;
                } else {
                    $store = Store::create($storeAttributes);
                    $created++;
                }

                // Ubicación
                $mapsQuery = urlencode($item['name'] . ', ' . $item['address'] . ', Encarnación, Paraguay');
                StoreLocation::updateOrCreate(
                    ['store_id' => $store->id],
                    [
                        'address' => $item['address'],
                        'latitude' => $item['lat'],
                        'longitude' => $item['lng'],
                        'google_maps_url' => "https://www.google.com/maps/search/?api=1&query={$mapsQuery}",
                        'hours_text' => $item['hours'],
                    ]
                );

                // Contacto (datos de demostración seguros y bien formateados)
                $demoNumberSuffix = str_pad((string) (101 + $index), 3, '0', STR_PAD_LEFT);
                $demoWhatsapp = "+595 985 000 {$demoNumberSuffix}";
                $demoLandline = "+595 71 200 {$demoNumberSuffix}";
                $handle = Str::slug($item['name'], '');

                StoreContact::updateOrCreate(
                    ['store_id' => $store->id],
                    [
                        'contact_number' => $demoLandline,
                        'whatsapp' => $demoWhatsapp,
                        'contact_email' => "contacto@{$slug}.demo.zonacompras.com.py",
                        'website' => $item['website'] ?? null,
                        'instagram' => $handle . '_enc',
                        'facebook' => $handle . '.encarnacion',
                        'tiktok' => in_array($catSlug, ['electronica', 'gastronomia', 'ropa', 'belleza-y-joyeria', 'deportes'], true)
                            ? $handle . '.py'
                            : null,
                    ]
                );

                // Métodos de pago
                $pmIds = [];
                foreach ($item['payments'] ?? ['cash', 'debit_card', 'transfer'] as $pmName) {
                    if (isset($paymentMethods[$pmName])) {
                        $pmIds[] = $paymentMethods[$pmName];
                    }
                }
                $store->paymentMethods()->sync($pmIds);

                // Destinos de envío
                $shipSync = [];
                foreach ($item['shippings'] ?? ['paraguay'] as $country) {
                    if (isset($shippingDestinations[$country])) {
                        $shipSync[$shippingDestinations[$country]] = [
                            'estimated_days' => $country === 'paraguay' ? 1 : 3,
                            'cost_info' => $country === 'paraguay' ? 'Envío local en Encarnación y todo el país' : 'Retiro en tienda o encomienda fronteriza',
                        ];
                    }
                }
                $store->shippingDestinations()->sync($shipSync);

                // Productos / Servicios de muestra
                foreach ($item['products'] ?? [] as $prod) {
                    Product::updateOrCreate(
                        [
                            'store_id' => $store->id,
                            'name' => $prod['name'],
                        ],
                        [
                            'price' => $prod['price'],
                            'category' => $prod['category'] ?? $catMeta['name'],
                            'stock' => $prod['stock'] ?? 10,
                            'description' => "Artículo de demostración disponible en {$item['name']} ({$item['zone']}, Encarnación). Precio referencial de muestra.",
                        ]
                    );
                    $productsCount++;
                }
            }
        });

        return [
            'stores_created' => $created,
            'stores_updated' => $updated,
            'total_demo_stores' => Store::where('is_demo', true)->count(),
            'products_seeded' => $productsCount,
            'categories_total' => StoreCategory::count(),
            'zones_total' => Zone::count(),
        ];
    }

    /**
     * Elimina únicamente las tiendas de muestra (is_demo = true), sus productos,
     * contactos, ubicaciones, archivos SVG generados y opcionalmente categorías/zonas vacías.
     */
    public function clear(bool $cleanEmptyMeta = false): array
    {
        $demoStoreIds = Store::where('is_demo', true)->pluck('id');
        $storesCount = $demoStoreIds->count();
        $productsCount = $storesCount > 0
            ? Product::whereIn('store_id', $demoStoreIds)->count()
            : 0;

        $removedCategories = 0;
        $removedZones = 0;
        $removedOwner = false;

        DB::transaction(function () use (
            $demoStoreIds,
            $cleanEmptyMeta,
            &$removedCategories,
            &$removedZones,
            &$removedOwner
        ) {
            if ($demoStoreIds->isNotEmpty()) {
                // Borrar cada tienda dispara ON DELETE CASCADE en products, contacts, locations, pivots, analytics
                Store::whereIn('id', $demoStoreIds)->delete();
            }

            // Eliminar usuario demo solo si no posee tiendas reales
            $demoUser = User::where('email', self::DEMO_OWNER_EMAIL)->first();
            if ($demoUser && Store::where('owner_id', $demoUser->id)->count() === 0) {
                $demoUser->delete();
                $removedOwner = true;
            }

            if ($cleanEmptyMeta) {
                foreach (self::DEMO_ADDED_CATEGORIES as $slug) {
                    $cat = StoreCategory::where('slug', $slug)->first();
                    if ($cat && Store::where('category_id', $cat->id)->count() === 0) {
                        $cat->delete();
                        $removedCategories++;
                    }
                }

                foreach (self::DEMO_ADDED_ZONES as $zoneName) {
                    $zone = Zone::where('name', $zoneName)->first();
                    if ($zone && Store::where('zone_id', $zone->id)->count() === 0) {
                        $zone->delete();
                        $removedZones++;
                    }
                }
            }
        });

        // Limpiar carpetas de logos y portadas generadas para la demo
        $disk = Storage::disk('public');
        $removedFiles = 0;
        foreach (['logos/demo', 'covers/demo'] as $dir) {
            if ($disk->exists($dir)) {
                $removedFiles += count($disk->files($dir));
                $disk->deleteDirectory($dir);
            }
        }

        return [
            'stores_deleted' => $storesCount,
            'products_deleted' => $productsCount,
            'files_deleted' => $removedFiles,
            'owner_deleted' => $removedOwner,
            'categories_deleted' => $removedCategories,
            'zones_deleted' => $removedZones,
            'real_stores_remaining' => Store::where('is_demo', false)->count(),
        ];
    }

    /**
     * Retorna el estado actual de datos de muestra vs datos reales.
     */
    public function status(): array
    {
        $demoStoreIds = Store::where('is_demo', true)->pluck('id');
        $disk = Storage::disk('public');
        $files = ($disk->exists('logos/demo') ? count($disk->files('logos/demo')) : 0)
            + ($disk->exists('covers/demo') ? count($disk->files('covers/demo')) : 0);

        return [
            'demo_stores' => $demoStoreIds->count(),
            'real_stores' => Store::where('is_demo', false)->count(),
            'demo_products' => $demoStoreIds->isNotEmpty() ? Product::whereIn('store_id', $demoStoreIds)->count() : 0,
            'real_products' => Product::whereHas('store', fn ($q) => $q->where('is_demo', false))->count(),
            'demo_files' => $files,
        ];
    }

    /**
     * Genera un logo SVG nítido con monograma y gradiente por rubro.
     */
    private function buildLogoSvg(string $storeName, string $categoryName, string $c1, string $c2): string
    {
        $initials = $this->extractInitials($storeName);
        $safeInitials = htmlspecialchars($initials, ENT_XML1, 'UTF-8');
        $shortName = Str::limit($storeName, 20, '');
        $safeName = htmlspecialchars(mb_strtoupper($shortName), ENT_XML1, 'UTF-8');
        $safeCat = htmlspecialchars(mb_strtoupper($categoryName), ENT_XML1, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 320" width="320" height="320">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
    <linearGradient id="shine" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#ffffff" stop-opacity="0.22"/>
      <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
    </linearGradient>
  </defs>
  <rect width="320" height="320" rx="64" fill="url(#bg)"/>
  <circle cx="268" cy="56" r="78" fill="#ffffff" fill-opacity="0.08"/>
  <circle cx="48" cy="284" r="92" fill="#000000" fill-opacity="0.09"/>
  <rect x="14" y="14" width="292" height="292" rx="52" fill="none" stroke="#ffffff" stroke-opacity="0.24" stroke-width="2"/>
  <path d="M0 64 Q160 120 320 64 L320 0 L0 0 Z" fill="url(#shine)"/>
  <text x="160" y="168" text-anchor="middle" font-family="Inter, Segoe UI, Arial, sans-serif" font-size="96" font-weight="900" letter-spacing="-3" fill="#ffffff">{$safeInitials}</text>
  <rect x="52" y="206" width="216" height="2" rx="1" fill="#ffffff" fill-opacity="0.3"/>
  <text x="160" y="236" text-anchor="middle" font-family="Inter, Segoe UI, Arial, sans-serif" font-size="14" font-weight="800" letter-spacing="1.2" fill="#ffffff" fill-opacity="0.95">{$safeName}</text>
  <text x="160" y="260" text-anchor="middle" font-family="Inter, Segoe UI, Arial, sans-serif" font-size="11" font-weight="700" letter-spacing="2" fill="#ffffff" fill-opacity="0.72">{$safeCat}</text>
</svg>
SVG;
    }

    /**
     * Genera una portada SVG panorámica (1200x400) para el hero de la tienda.
     */
    private function buildCoverSvg(string $storeName, string $zoneName, string $categoryName, string $c1, string $c2): string
    {
        $safeCat = htmlspecialchars(mb_strtoupper($categoryName . ' • ' . $zoneName), ENT_XML1, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 400" width="1200" height="400">
  <defs>
    <linearGradient id="cbg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0f172a"/>
      <stop offset="48%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
    <radialGradient id="glow1" cx="82%" cy="22%" r="45%">
      <stop offset="0%" stop-color="#ffffff" stop-opacity="0.24"/>
      <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
    </radialGradient>
    <radialGradient id="glow2" cx="18%" cy="85%" r="40%">
      <stop offset="0%" stop-color="{$c2}" stop-opacity="0.45"/>
      <stop offset="100%" stop-color="{$c2}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="1200" height="400" fill="url(#cbg)"/>
  <rect width="1200" height="400" fill="url(#glow1)"/>
  <rect width="1200" height="400" fill="url(#glow2)"/>
  <circle cx="1040" cy="80" r="220" fill="none" stroke="#ffffff" stroke-opacity="0.10" stroke-width="2"/>
  <circle cx="1040" cy="80" r="150" fill="none" stroke="#ffffff" stroke-opacity="0.08" stroke-width="2"/>
  <circle cx="140" cy="360" r="190" fill="none" stroke="#ffffff" stroke-opacity="0.08" stroke-width="2"/>
  <path d="M0 320 Q300 260 600 315 T1200 290 L1200 400 L0 400 Z" fill="#0f172a" fill-opacity="0.28"/>
  <text x="1150" y="366" text-anchor="end" font-family="Inter, Segoe UI, Arial, sans-serif" font-size="16" font-weight="800" letter-spacing="3" fill="#ffffff" fill-opacity="0.42">{$safeCat} • ENCARNACIÓN</text>
</svg>
SVG;
    }

    private function extractInitials(string $name): string
    {
        $ignore = ['de', 'del', 'la', 'las', 'el', 'los', 'y', 'e', 'srl', 's.r.l.', 'sa', 's.a.', 's.a.e.'];
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $name);
        $words = array_values(array_filter(explode(' ', trim($clean)), function ($w) use ($ignore) {
            return $w !== '' && !in_array(mb_strtolower($w), $ignore, true);
        }));

        if (count($words) >= 2) {
            return mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        }

        if (count($words) === 1) {
            return mb_strtoupper(mb_substr($words[0], 0, 2));
        }

        return 'ZC';
    }
}
