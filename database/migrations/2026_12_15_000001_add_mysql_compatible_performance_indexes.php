<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addIndexIfMissing('products', ['store_id', 'created_at'], 'idx_products_store_created');
        $this->addIndexIfMissing('products', ['slug'], 'idx_products_slug');
        $this->addIndexIfMissing('products', ['category'], 'idx_products_category');
        $this->addIndexIfMissing('products', ['master_product_id', 'price'], 'idx_products_master_price');
        $this->addIndexIfMissing('stores', ['status', 'is_suspended', 'is_featured'], 'idx_stores_visibility');
        $this->addIndexIfMissing('subscription_requests', ['store_id', 'status'], 'idx_sub_req_store_status');
        $this->addIndexIfMissing('master_products', ['name'], 'idx_master_products_name');
        $this->addIndexIfMissing('master_products', ['category'], 'idx_master_products_category');
    }

    public function down(): void
    {
        $this->dropIndexIfExists('products', 'idx_products_store_created');
        $this->dropIndexIfExists('products', 'idx_products_slug');
        $this->dropIndexIfExists('products', 'idx_products_category');
        $this->dropIndexIfExists('products', 'idx_products_master_price');
        $this->dropIndexIfExists('stores', 'idx_stores_visibility');
        $this->dropIndexIfExists('subscription_requests', 'idx_sub_req_store_status');
        $this->dropIndexIfExists('master_products', 'idx_master_products_name');
        $this->dropIndexIfExists('master_products', 'idx_master_products_category');
    }

    private function addIndexIfMissing(string $table, array $columns, string $indexName): void
    {
        if (! Schema::hasTable($table) || $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->index($columns, $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! Schema::hasTable($table) || ! $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
            $blueprint->dropIndex($indexName);
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            $rows = DB::select(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ? LIMIT 1',
                [$table, $indexName]
            );
            return ! empty($rows);
        }

        if ($driver === 'pgsql') {
            $rows = DB::select(
                'SELECT 1 FROM pg_indexes WHERE schemaname = current_schema() AND tablename = ? AND indexname = ? LIMIT 1',
                [$table, $indexName]
            );
            return ! empty($rows);
        }

        return false;
    }
};
