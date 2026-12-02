<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            Order::factory()->create([
                'user_id' => User::inRandomOrder()->firstOrFail()->id,
            ]);
        }
    }
}
