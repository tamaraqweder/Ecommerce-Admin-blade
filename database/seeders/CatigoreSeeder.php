<?php

namespace Database\Seeders;
use App\Models\Catigore;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatigoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                Catigore::factory()->count(10)->create();

    }
}
