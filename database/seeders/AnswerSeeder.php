<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Questionnaire;
use App\Models\Answer;

class AnswerSeeder extends Seeder
{
    public function run(): void
    {
        $qs = Questionnaire::all();

        foreach (User::all() as $u) {
            $q = $qs->random();

            // مثال JSON لثلاث إجابات
            $a1 = fake()->randomElement(['sweet','bitter']);
            $a2 = fake()->randomElement(['nuts_ok','nuts_no']);
            $a3 = fake()->randomElement(['dark','milk']);

            Answer::create([
                'user_ID'          => $u->user_ID,
                'questionnaire_ID' => $q->questionnaire_ID,
                'answer_text'           => json_encode([$a1,$a2,$a3]),
            ]);
        }
    }
}