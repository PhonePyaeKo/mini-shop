<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'iPhone 15',
                'price' => 1200,
                'stock' => 10,
            ],
            [
                'name' => 'Samsung S25',
                'price' => 1000,
                'stock' => 15,
            ],
            [
                'name' => 'MacBook Air',
                'price' => 1500,
                'stock' => 5,
            ],
            [
                'name' => 'AirPods Pro',
                'price' => 250,
                'stock' => 20,
            ],
            [
                'name' => 'Apple Watch',
                'price' => 450,
                'stock' => 8,
            ],
        ]);
    }
}
