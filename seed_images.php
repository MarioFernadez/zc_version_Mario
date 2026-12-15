<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\ProductImage;

$products = Product::all();
foreach ($products as $p) {
    if ($p->category === 'Celulares' || $p->category === 'Electrónica' || $p->category === 'Notebooks' || $p->category === 'Audio') {
        ProductImage::updateOrCreate(
            ['store_id' => $p->store_id, 'product_name' => $p->name],
            ['image_path' => 'products/generic_elec.png']
        );
    }
}
echo "Applied generic images to electronics products.\n";
