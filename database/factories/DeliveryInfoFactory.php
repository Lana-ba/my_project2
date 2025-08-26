<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryInfoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'delivery_name' => $this->faker->name(),
            'delivery_phone' => $this->faker->phoneNumber(),
            'is_available' => $this->faker->boolean(),
        ];
    }
}