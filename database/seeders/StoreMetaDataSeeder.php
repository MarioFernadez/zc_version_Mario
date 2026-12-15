<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoreMetaDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Métodos de pago
        $paymentMethods = [
            ['name' => 'cash', 'display_name' => 'Efectivo', 'icon' => '💵', 'order_index' => 1],
            ['name' => 'credit_card', 'display_name' => 'Tarjeta de Crédito', 'icon' => '💳', 'order_index' => 2],
            ['name' => 'debit_card', 'display_name' => 'Tarjeta de Débito', 'icon' => '💳', 'order_index' => 3],
            ['name' => 'transfer', 'display_name' => 'Transferencia Bancaria', 'icon' => '🏦', 'order_index' => 4],
            ['name' => 'mercado_pago', 'display_name' => 'Mercado Pago', 'icon' => '💰', 'order_index' => 5],
            ['name' => 'pix', 'display_name' => 'PIX', 'icon' => '🇧🇷', 'order_index' => 6],
        ];

        foreach ($paymentMethods as $pm) {
            \DB::table('payment_methods')->updateOrInsert(['name' => $pm['name']], $pm);
        }

        // Destinos de envío
        $destinations = [
            ['country' => 'paraguay', 'country_code' => 'PY', 'display_name' => 'Paraguay', 'order_index' => 1],
            ['country' => 'argentina', 'country_code' => 'AR', 'display_name' => 'Argentina', 'order_index' => 2],
            ['country' => 'brazil', 'country_code' => 'BR', 'display_name' => 'Brasil', 'order_index' => 3],
            ['country' => 'uruguay', 'country_code' => 'UY', 'display_name' => 'Uruguay', 'order_index' => 4],
        ];

        foreach ($destinations as $d) {
            \DB::table('shipping_destinations')->updateOrInsert(['country' => $d['country']], $d);
        }
    }
}
