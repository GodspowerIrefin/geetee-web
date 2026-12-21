<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 12 team members with varied data
        Team::factory(12)->create();
        
        // Create 3 featured team members (leadership)
        Team::factory(3)->create([
            'is_featured' => true,
            'is_active' => true,
            'department' => 'Leadership'
        ]);
        
        // Create 2 inactive team members
        Team::factory(2)->create([
            'is_active' => false,
            'is_featured' => false
        ]);
    }
}
