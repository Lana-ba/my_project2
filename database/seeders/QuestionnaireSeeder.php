<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Questionnaire;

class QuestionnaireSeeder extends Seeder
{
    public function run(): void
    {
        
        Questionnaire::create([
            'question_1' => 'Sweet or bitter?',
            'question_2' => 'Nuts Allergy?',
            'question_3' => 'Dark or Milk?',
        ]);
    }
}