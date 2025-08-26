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
        Schema::create('answers', function (Blueprint $table) {
            $table->id('answer_ID'); // Primary Key
            $table->foreignId('questionnaire_ID')->constrained('questionnaires', 'questionnaire_ID'); // Foreign Key to questionnaires table
            $table->foreignId('user_ID')->constrained('users', 'user_ID'); // Foreign Key to users table
            $table->string('answer_text', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
