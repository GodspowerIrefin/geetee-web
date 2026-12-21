<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 clients with varied data
        Client::factory(10)->create();
        
        // Create 4 featured clients
        Client::factory(4)->create([
            'is_featured' => true,
            'status' => 'active'
        ]);
        
        // Create 2 inactive clients
        Client::factory(2)->create([
            'status' => 'inactive',
            'is_featured' => false
        ]);
        
        // Create 2 pending clients
        Client::factory(2)->create([
            'status' => 'pending',
            'is_featured' => false
        ]);
    }
}
