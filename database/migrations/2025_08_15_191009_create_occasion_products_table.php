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
        Schema::create('occasion_products', function (Blueprint $table) {
           $table->id('occasion_product_ID'); // مفتاح أساسي
            $table->foreignId('product_ID')->constrained('products','product_ID'); // مفتاح خارجي
            $table->decimal('discount', 5, 2)->nullable();
            $table->decimal('value', 8, 2)->nullable();
            $table->text('note')->nullable();
            $table->date('end_date')->nullable();
            $table->string('occasion_name',255)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('occasion_products');
    }
};
