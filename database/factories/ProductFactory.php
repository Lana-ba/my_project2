<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            // 'category_ID' نمرّره من الـ Seeder للمطابقة الصحيحة
            'name'            => $this->faker->words(2, true),
            'description'     => $this->faker->sentence(),
            'price'           => $this->faker->randomFloat(2, 1, 50),
            'quantity'        => $this->faker->numberBetween(10, 200),
            'component'       => $this->faker->word(),      // إذا عندك هالحقل
            'expiration_date' => $this->faker->date('Y-m-d')
        ];
    }
}