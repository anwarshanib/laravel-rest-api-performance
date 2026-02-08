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
        $products = [
            ['category_id' => 1, 'name' => 'Laptop', 'sku' => 'LAP001', 'description' => 'High-performance laptop', 'price' => 999.99, 'stock' => 50, 'is_active' => true],
            ['category_id' => 1, 'name' => 'Smartphone', 'sku' => 'PHN001', 'description' => 'Latest smartphone', 'price' => 699.99, 'stock' => 100, 'is_active' => true],
            ['category_id' => 2, 'name' => 'T-Shirt', 'sku' => 'TSH001', 'description' => 'Cotton t-shirt', 'price' => 19.99, 'stock' => 200, 'is_active' => true],
            ['category_id' => 2, 'name' => 'Jeans', 'sku' => 'JNS001', 'description' => 'Blue denim jeans', 'price' => 49.99, 'stock' => 150, 'is_active' => true],
            ['category_id' => 3, 'name' => 'Programming Book', 'sku' => 'BK001', 'description' => 'Learn to code', 'price' => 39.99, 'stock' => 75, 'is_active' => true],
            ['category_id' => 4, 'name' => 'Garden Tools Set', 'sku' => 'GRD001', 'description' => 'Complete garden tools', 'price' => 89.99, 'stock' => 30, 'is_active' => true],
            ['category_id' => 5, 'name' => 'Basketball', 'sku' => 'SPT001', 'description' => 'Official size basketball', 'price' => 29.99, 'stock' => 80, 'is_active' => true],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
