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
        Schema::create('custom_chocolates', function (Blueprint $table) {
            $table->id('custom_chocolate_ID'); // Primary Key
            $table->foreignId('user_ID')->constrained('users','user_ID'); // Foreign Key
            $table->foreignId('base_product_ID')->constrained('products','product_ID'); // Foreign Key
            $table->string('base_type', 255);
            $table->integer('quantity');
            $table->decimal('price', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_chocolates');
    }
};
