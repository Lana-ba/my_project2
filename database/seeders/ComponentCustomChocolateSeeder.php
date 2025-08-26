<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Component;
use App\Models\CustomChocolate;

class ComponentCustomChocolateSeeder extends Seeder
{
    public function run(): void
    {
        foreach (CustomChocolate::all() as $cc) {
            foreach (Component::inRandomOrder()->limit(rand(1,3))->get() as $cmp) {
                $cc->components()->attach($cmp->component_ID /*, ['quantity'=>..]*/);
            }
        }
    }
}