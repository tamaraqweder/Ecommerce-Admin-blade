<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Seller;
use App\Models\Catigore;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            Product::factory()->create([
                'seller_id' => Seller::inRandomOrder()->firstOrFail()->id,
                'catigore_id' => Catigore::inRandomOrder()->firstOrFail()->id,
            ]);
        }
    }
}
