<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory()->count(10)->create();

        // TODO alumnat: modifica la quantitat perquè se'n creen almenys 30.
    }
}
