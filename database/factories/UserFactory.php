<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_name'     => $this->faker->name(),
            'user_email'    => $this->faker->unique()->safeEmail(),
            'user_password' => Hash::make('password'), 
        ];
    }
}