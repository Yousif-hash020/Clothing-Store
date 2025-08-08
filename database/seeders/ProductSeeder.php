<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample products
        Product::factory(30)->create();
        
        // Create some featured products
        Product::factory(5)->create([
            'is_featured' => true,
        ]);
        
        // Create some out of stock products
        Product::factory(3)->create([
            'stock_quantity' => 0,
        ]);
        
        // Create some low stock products
        Product::factory(5)->create([
            'stock_quantity' => 5,
        ]);
    }
}