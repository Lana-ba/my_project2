<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('PROMO###')),
            'discount_value' => $this->faker->numberBetween(5, 30),        
            'discount_percentage' => $this->faker->numberBetween(0, 50),           
            'is_active' => $this->faker->boolean(),                      
        ];
    }
}