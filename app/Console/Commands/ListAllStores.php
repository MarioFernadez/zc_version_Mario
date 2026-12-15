<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ListAllStores extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-all-stores';

    public function handle()
    {
        $stores = \App\Models\Store::all();
        foreach ($stores as $store) {
            $this->info($store->name);
        }
    }
}
