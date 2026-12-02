<?php

namespace Database\Factories;

use App\Models\Catigore;
use Illuminate\Database\Eloquent\Factories\Factory;

class CatigoreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'description' => fake()->sentence(),
            'image' => null,
            'status' => fake()->boolean(),
        ];
    }
}
