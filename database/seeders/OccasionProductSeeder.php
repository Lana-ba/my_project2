<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\OccasionProduct;

class OccasionProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Product::all() as $p) {
            if (rand(0,1)) {
                OccasionProduct::create([
                    'product_ID'     => $p->product_ID,
                    'discount'       => rand(5,30),
                    'value'          => rand(1,100),
                    'note'           => 'Seasonal offer',
                    'end_Date'       => now()->addDays(rand(10,60))->format('Y-m-d'),
                    'occasion_Name'  => 'Holiday',
                    'description'    => 'Auto seeded',
                ]);
            }
        }
    }
}