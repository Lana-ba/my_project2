<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            
            'status' => $this->faker->randomElement(['pending','paid','shipped']),
            'order_Date'  => $this->faker->date('Y-m-d'),
            'customer_address' => $this->faker->address(),
            
        ];
    }
}