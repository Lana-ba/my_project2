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
        Schema::create('component_custom_chocolates', function (Blueprint $table) {
           $table->id('component_custom_chocolate_ID'); // Primary Key
            $table->foreignId('component_ID')->constrained('components','component_ID'); // Foreign Key
            $table->foreignId('custom_chocolate_ID')->constrained('custom_chocolates','custom_chocolate_ID'); // Foreign Key
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('component_custom_chocolates');
    }
};
