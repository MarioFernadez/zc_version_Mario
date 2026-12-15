<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$store = \App\Models\Store::where('slug', 'soteweb')->first();

if ($store) {
    $store->update([
        'description' => 'Soteweb es tu aliado tecnológico en Encarnación. Ofrecemos una amplia gama de soluciones informáticas, domótica y servicios digitales para potenciar tu negocio o mejorar tu hogar.',
        'status' => 'approved',
        'is_featured' => true
    ]);

    $store->location()->updateOrCreate([], [
        'address' => 'Calle Los Ceibos casi Avda. Costanera, Encarnación',
        'hours_text' => 'Lunes a Viernes de 08:30 a 17:30',
        'google_maps_url' => 'https://maps.google.com'
    ]);

    $store->contact()->updateOrCreate([], [
        'whatsapp' => '595981762444',
        'contact_email' => 'soporte@soteweb.com.py',
        'contact_number' => '071 200000',
        'website' => 'https://soteweb.com.py',
        'instagram' => '@soteweb_py',
        'facebook' => 'https://facebook.com/soteweb'
    ]);

    echo "SOTEWEB_FIXED";
} else {
    echo "SOTEWEB_NOT_FOUND";
}
