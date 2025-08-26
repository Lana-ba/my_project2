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
        Schema::create('box_products', function (Blueprint $table) {
            $table->id('box_product_ID');
            $table->foreignId('box_ID')->constrained('chocolate_boxs', 'box_ID');
            $table->foreignId('product_ID')->constrained('products', 'product_ID');
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('box_products');
    }
};
