<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin account
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
        ]);
        
        // Regular user account
        User::create([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => Hash::make('User@123'),
            'role' => 'user',
        ]);
    }
}
