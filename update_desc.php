<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$p = Product::where('name', 'ilike', '%MacBook Air 13%')->first();
if ($p) {
    $p->description = "El MacBook Air con chip M2 es increíblemente fino y rápido.\n\n- Pantalla Liquid Retina de 13.6\"\n- Chip M2 de Apple\n- 8GB RAM / 256GB SSD\n- Hasta 18 horas de batería\n- GPU de 8 núcleos";
    $p->save();
    echo "Description updated for: " . $p->name . "\n";
} else {
    echo "Product not found.\n";
}
