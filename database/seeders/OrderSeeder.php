<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach (User::all() as $u) {
            foreach (range(1, rand(1,3)) as $_) {
                $order = Order::factory()->create([
                    'user_ID' => $u->user_ID,
                ]);

                foreach ($products->random(rand(1,4)) as $p) {
                    $order->products()->attach($p->product_ID, [
                        'quantity' => rand(1,5),
                        'price'  => $p->price,
                    ]);
                }
            }
        }
    }
}