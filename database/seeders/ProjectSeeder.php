<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 15 projects with varied data
        Project::factory(15)->create();
        
        // Create 3 featured projects
        Project::factory(3)->create([
            'is_featured' => true,
            'status' => 'completed'
        ]);
        
        // Create 2 ongoing projects
        Project::factory(2)->create([
            'status' => 'in_progress',
            'is_featured' => false
        ]);
    }
}
