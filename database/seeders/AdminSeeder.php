<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin (skip if already exists)
        User::firstOrCreate(
            ['email' => 'admin@edu.com'],
            [
                'name'     => 'System Admin',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        // Create a sample faculty
        User::firstOrCreate(
            ['email' => 'faculty@edu.com'],
            [
                'name'     => 'Sample Faculty',
                'password' => Hash::make('faculty123'),
                'role'     => 'faculty',
            ]
        );

        // Create a sample student
        User::firstOrCreate(
            ['email' => 'student@edu.com'],
            [
                'name'     => 'Sample Student',
                'password' => Hash::make('student123'),
                'role'     => 'student',
            ]
        );
    }
}
