<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Answer;
use App\Models\Product;
use App\Models\SuggestProduct;

class SuggestProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach (Answer::all() as $ans) {
            foreach ($products->random(rand(1,3)) as $p) {
                SuggestProduct::create([
                    'product_ID' => $p->product_ID,
                    'answer_ID'  => $ans->answer_ID,
                ]);
            }
        }
    }
}