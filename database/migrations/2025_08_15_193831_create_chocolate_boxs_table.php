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
        Schema::create('chocolate_boxs', function (Blueprint $table) {
            $table->id('box_ID'); // Primary Key
             $table->foreignId('user_ID')->constrained('users', 'user_ID')->nullable();
            $table->boolean('is_custom')->default(false); // 0 for not custom, 1 for custom
            $table->string('box_name', 255);
            $table->string('box_image', 255)->nullable();
            $table->decimal('price', 8, 2);
            $table->string('box_type', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chocolate_boxs');
    }
};
