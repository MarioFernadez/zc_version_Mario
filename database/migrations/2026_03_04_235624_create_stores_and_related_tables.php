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
        // 1. Catálogo de Métodos de Pago
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // 2. Catálogo de Destinos de Envío
        Schema::create('shipping_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('country')->unique();
            $table->string('country_code');
            $table->string('display_name');
            $table->boolean('is_active')->default(true);
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // 3. Tiendas
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->decimal('rating', 3, 2)->default(0);
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->string('price_list_csv_path')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('zone_id')->nullable();
            $table->timestamps();
        });

        // 4. Relación Tienda - Métodos de Pago
        Schema::create('store_payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->foreignId('payment_method_id')->constrained()->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Relación Tienda - Destinos de Envío
        Schema::create('store_shipping', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->foreignId('destination_id')->constrained('shipping_destinations')->onDelete('cascade');
            $table->integer('estimated_days')->nullable();
            $table->text('cost_info')->nullable();
            $table->timestamps();
        });

        // 6. Contactos de Tienda
        Schema::create('store_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->string('contact_number')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('website')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('twitter')->nullable();
            $table->string('tiktok')->nullable();
            $table->timestamps();
        });

        // 7. Ubicaciones de Tienda
        Schema::create('store_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('google_maps_url')->nullable();
            $table->text('hours_text')->nullable();
            $table->timestamps();
        });

        // 8. Imágenes de Productos (relacionadas por nombre al CSV)
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->string('product_name');
            $table->string('image_path');
            $table->timestamps();

            $table->unique(['store_id', 'product_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('store_locations');
        Schema::dropIfExists('store_contacts');
        Schema::dropIfExists('store_shipping');
        Schema::dropIfExists('store_payment_methods');
        Schema::dropIfExists('stores');
        Schema::dropIfExists('shipping_destinations');
        Schema::dropIfExists('payment_methods');
    }
};
