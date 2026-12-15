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
        Schema::table('sidebar_banners', function (Blueprint $table) {
            $table->string('type')->default('vertical')->index()->after('link'); // vertical (265x600) | square (265x265)
            $table->integer('order_index')->default(0)->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sidebar_banners', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn(['type', 'order_index']);
        });
    }
};
