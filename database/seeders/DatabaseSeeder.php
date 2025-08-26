<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
   public function run(): void
{
    $this->call([
        CategorySeeder::class,
        ProductSeeder::class,
        UserSeeder::class,

        PromoCodeSeeder::class,
        DeliveryInfoSeeder::class,
        QuoteSeeder::class,
        ComponentSeeder::class,
        QuestionnaireSeeder::class,

        ShoppingCartSeeder::class,
        FavoriteSeeder::class,
        ReviewSeeder::class,
        OrderSeeder::class,
        ChocolateBoxSeeder::class,

        AnswerSeeder::class,
        SuggestProductSeeder::class,

        CustomChocolateSeeder::class,
        ComponentCustomChocolateSeeder::class,

        OccasionProductSeeder::class, 
    ]);
}
}
