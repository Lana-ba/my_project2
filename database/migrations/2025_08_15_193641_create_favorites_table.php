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
        Schema::create('favorites', function (Blueprint $table) {
          $table->id('favorite_ID'); // Primary Key
            $table->foreignId('user_ID')->constrained('users', 'user_ID'); // Foreign Key
            $table->foreignId('product_ID')->constrained('products', 'product_ID'); // Foreign Key
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
