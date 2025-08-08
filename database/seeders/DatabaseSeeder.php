<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call the admin seeder
        $this->call(AdminSeeder::class);
        
        // Create sample users
        User::factory(20)->create();

        // Seed products
        $this->call(ProductSeeder::class);
    }
}
