<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('api_token', 80)->unique()->nullable()->after('slug');
            $table->string('sync_mode')->default('manual')->after('api_token'); // 'manual' (CSV) o 'api' (POS)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['api_token', 'sync_mode']);
        });
    }
};
