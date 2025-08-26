<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ChocolateBoxFactory extends Factory
{
    public function definition(): array
    {
        return [
            // 'user_ID' من الـ seeder
            'box_name'  => 'Box '.$this->faker->unique()->numberBetween(1, 9999),
            'box_image' => null,
            'price' => $this->faker->numberBetween(10, 40),
            'is_custom' => $this->faker->boolean(), 
            'box_type' => $this->faker->randomElement(['ready','custom']),
        ];
    }
}