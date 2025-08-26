<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Review;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach (User::all() as $u) {
            foreach ($products->random(rand(1, 3)) as $p) {
                Review::factory()->create([
                    'user_ID'    => $u->user_ID,
                    'product_ID' => $p->product_ID,
                ]);
            }
        }
    }
}