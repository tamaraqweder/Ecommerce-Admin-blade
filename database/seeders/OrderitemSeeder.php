<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Orderitem;
use Illuminate\Database\Seeder;

class OrderitemSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();

        foreach ($orders as $order) {
            $products = Product::inRandomOrder()->limit(3)->get();

            foreach ($products as $product) {
                Orderitem::factory()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'unit_price' => $product->price,
                ]);
            }
        }
    }
}
