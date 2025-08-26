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
        Schema::create('suggest_products', function (Blueprint $table) {
           $table->id('suggest_product_ID'); // Primary Key
           $table->foreignId('product_ID')->constrained('products','product_ID'); // Foreign Key
           $table->foreignId('answer_ID')->constrained('answers','answer_ID'); // Foreign Key
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suggest_products');
    }
};
