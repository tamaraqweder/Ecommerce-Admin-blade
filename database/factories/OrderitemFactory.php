<?php

namespace Database\Factories;

use App\Models\Orderitem;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderitemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quantity' => fake()->numberBetween(1, 5),
        ];
    }
}
