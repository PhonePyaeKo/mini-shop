<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'product_code' => 'PRD-' . strtoupper(Str::random(8)),
                'name' => 'iPhone 15',
                'price' => 1200,
                'stock' => 10,
            ],
            [
                'product_code' => 'PRD-' . strtoupper(Str::random(8)),
                'name' => 'Samsung S25',
                'price' => 1000,
                'stock' => 15,
            ],
            [
                'product_code' => 'PRD-' . strtoupper(Str::random(8)),
                'name' => 'MacBook Air',
                'price' => 1500,
                'stock' => 5,
            ],
            [
                'product_code' => 'PRD-' . strtoupper(Str::random(8)),
                'name' => 'AirPods Pro',
                'price' => 250,
                'stock' => 20,
            ],
            [
                'product_code' => 'PRD-' . strtoupper(Str::random(8)),
                'name' => 'Apple Watch',
                'price' => 450,
                'stock' => 8,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
