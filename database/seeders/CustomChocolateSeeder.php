<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\CustomChocolate;

class CustomChocolateSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach (User::all() as $u) {
            foreach (range(1, rand(0,2)) as $_) {
                CustomChocolate::factory()->create([
                    'user_ID'  => $u->user_ID,
                    'base_product_ID' => $products->random()->product_ID,
                ]);
            }
        }
    }
}