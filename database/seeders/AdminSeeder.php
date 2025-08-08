<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default super admin
        Admin::updateOrCreate(
            ['email' => 'admin@clothingstore.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@clothingstore.com',
                'password' => Hash::make('admin123'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        // Create a regular admin
        Admin::updateOrCreate(
            ['email' => 'manager@clothingstore.com'],
            [
                'name' => 'Store Manager',
                'email' => 'manager@clothingstore.com',
                'password' => Hash::make('manager123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Create a moderator
        Admin::updateOrCreate(
            ['email' => 'moderator@clothingstore.com'],
            [
                'name' => 'Content Moderator',
                'email' => 'moderator@clothingstore.com',
                'password' => Hash::make('moderator123'),
                'role' => 'moderator',
                'is_active' => true,
            ]
        );

        $this->command->info('Admin users created successfully!');
        $this->command->line('');
        $this->command->line('Login Credentials:');
        $this->command->line('==================');
        $this->command->line('Super Admin:');
        $this->command->line('  Email: admin@clothingstore.com');
        $this->command->line('  Password: admin123');
        $this->command->line('');
        $this->command->line('Store Manager:');
        $this->command->line('  Email: manager@clothingstore.com');
        $this->command->line('  Password: manager123');
        $this->command->line('');
        $this->command->line('Moderator:');
        $this->command->line('  Email: moderator@clothingstore.com');
        $this->command->line('  Password: moderator123');
    }
}
