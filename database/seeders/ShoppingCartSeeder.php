<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ShoppingCart;

class ShoppingCartSeeder extends Seeder
{
    public function run(): void
    {
        foreach (User::all() as $u) {
            ShoppingCart::create(['user_ID' => $u->user_ID]);
        }
    }
}