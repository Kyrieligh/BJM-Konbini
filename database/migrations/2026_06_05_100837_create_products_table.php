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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullonDelete();
            $table->string('name_product', 255);
            $table->string('sku', 255)->unique()->comment('Stock Keeping Unit / Kode produk');
            $table->integer('harga_jual');
            $table->integer('harga_beli_pokok');
            $table->integer('stock');
            $table->integer('stock_minimal');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
