<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomChocolateFactory extends Factory
{
    public function definition(): array
    {
        return [
            
            'base_type' => $this->faker->randomElement(['bar','bonbon','mix']),
            'quantity'  => $this->faker->numberBetween(1, 12),
            'price'     => $this->faker->randomFloat(2, 5, 60),
        ];
    }
}