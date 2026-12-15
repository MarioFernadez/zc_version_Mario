<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Turn off transactions for this migration.
     */
    public $withinTransaction = false;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Enable pg_trgm for fuzzy search in PostgreSQL
        try {
            \DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');
        } catch (\Exception $e) {
            // Silently ignore if extension is not available or permission denied
        }

        // Core relational indexes
        try {
            \DB::statement('CREATE INDEX IF NOT EXISTS products_slug_index ON products (slug)');
            \DB::statement('CREATE INDEX IF NOT EXISTS products_category_index ON products (category)');
        } catch (\Exception $e) { }

        try {
            \DB::statement('CREATE INDEX IF NOT EXISTS master_products_name_index ON master_products (name)');
            \DB::statement('CREATE INDEX IF NOT EXISTS master_products_brand_index ON master_products (brand)');
            \DB::statement('CREATE INDEX IF NOT EXISTS master_products_category_index ON master_products (category)');
        } catch (\Exception $e) { }

        // 2. Specialized Trigram Indexes for %search% performance - only if extension exists
        try {
            \DB::statement('CREATE INDEX IF NOT EXISTS products_name_trgm_index ON products USING GIN (name gin_trgm_ops)');
            \DB::statement('CREATE INDEX IF NOT EXISTS products_category_trgm_index ON products USING GIN (category gin_trgm_ops)');
            \DB::statement('CREATE INDEX IF NOT EXISTS master_products_name_trgm_index ON master_products USING GIN (name gin_trgm_ops)');
        } catch (\Exception $e) {
            // Skip trigram indexes if pg_trgm is not installed on the system
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['slug']);
            $table->dropIndex(['category']);
        });
        
        \DB::statement('DROP INDEX IF EXISTS products_name_trgm_index');
        \DB::statement('DROP INDEX IF EXISTS products_category_trgm_index');
        \DB::statement('DROP INDEX IF EXISTS master_products_name_trgm_index');

        Schema::table('master_products', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['brand']);
            $table->dropIndex(['category']);
        });
    }
};
