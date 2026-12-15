<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckExpiredSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-expired-subscriptions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Revisa y suspende tiendas con suscripción vencida';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredStores = \App\Models\Store::whereHas('plan', function($query) {
                $query->where('price', '>', 0);
            })
            ->where('subscription_expires_at', '<', now())
            ->where('is_suspended', false)
            ->get();

        $count = 0;
        foreach ($expiredStores as $store) {
            $store->update(['is_suspended' => true]);
            $count++;
            $this->info("Tienda suspendida por vencimiento: {$store->name}");
        }

        $this->info("Proceso completado. Tiendas suspendidas: {$count}.");
    }
}
