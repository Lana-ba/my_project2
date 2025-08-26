<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AnswerFactory extends Factory
{
    public function definition(): array
    {
        
        $q1 = $this->faker->randomElement(['sweet','bitter']);   
        $q2 = $this->faker->randomElement(['nuts_ok','nuts_no']);
        $q3 = $this->faker->randomElement(['dark','milk']);       

        return [
            'answer_text' => json_encode([$q1, $q2, $q3]),
        ];
    }
}