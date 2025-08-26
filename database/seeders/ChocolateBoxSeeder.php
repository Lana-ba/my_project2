<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\ChocolateBox;

class ChocolateBoxSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach (User::all() as $u) {
            foreach (range(1, rand(0,2)) as $i) {
                $box = ChocolateBox::factory()->create([
                    'user_ID' => $u->user_ID,
                ]);

                foreach ($products->random(rand(1,5)) as $p) {
                    $box->products()->attach($p->product_ID, [
                        'quantity' => rand(1,6),
                    ]);
                }
            }
        }
    }
}