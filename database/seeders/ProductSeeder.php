<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        foreach (range(1, 30) as $_) {
            Product::factory()->create([
                'category_ID' => $categories->random()->category_ID,
            ]);
        }
    }
}