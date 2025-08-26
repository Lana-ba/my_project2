<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryInfo;

class DeliveryInfoSeeder extends Seeder
{
    public function run(): void
    {
        DeliveryInfo::factory()->count(5)->create();
    }
}