<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;

class FavoriteSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach (User::all() as $u) {
            foreach ($products->random(rand(2, 6)) as $p) {
                $u->favoriteProducts()->syncWithoutDetaching([$p->product_ID]);
            }
        }
    }
}