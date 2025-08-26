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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_ID'); // Primary Key
            $table->foreignId('user_ID')->constrained('users', 'user_ID'); // Foreign Key
            $table->foreignId('delivery_info_ID')->nullable()->constrained('delivery_infos', 'delivery_info_ID'); // Foreign Key
            $table->foreignId('promo_code_ID')->nullable()->constrained('promo_codes', 'promo_code_ID'); // Foreign Key
            $table->string('status', 255);
            $table->string('order_date', 255);
            $table->text('Customer_address');
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
