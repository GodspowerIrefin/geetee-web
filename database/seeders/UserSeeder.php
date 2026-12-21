<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@ckls.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create a test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@ckls.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create 2 regular users
        User::factory()
            ->count(2)
            ->create();

        // Create 2 additional users
        User::factory()
            ->count(2)
            ->create();

        // Create 2 unverified users
        User::factory()
            ->count(2)
            ->unverified()
            ->create();
    }
}