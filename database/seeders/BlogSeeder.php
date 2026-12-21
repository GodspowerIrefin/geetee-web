<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Admin;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have categories that align with Geetee Management Services
        if (Category::count() === 0) {
            Category::create([
                'name' => 'Tax Preparation',
                'slug' => 'tax-preparation',
                'description' => 'Tips and insights on tax preparation and filing',
                'status' => true,
                'sort_order' => 1
            ]);
            Category::create([
                'name' => 'Immigration Services',
                'slug' => 'immigration-services',
                'description' => 'Immigration document preparation and consulting guidance',
                'status' => true,
                'sort_order' => 2
            ]);
            Category::create([
                'name' => 'Financial Protection',
                'slug' => 'financial-protection',
                'description' => 'Life insurance and financial security strategies',
                'status' => true,
                'sort_order' => 3
            ]);
            Category::create([
                'name' => 'Business Services',
                'slug' => 'business-services',
                'description' => 'Notary, fingerprinting, and administrative services',
                'status' => true,
                'sort_order' => 4
            ]);
            Category::create([
                'name' => 'Client Success Stories',
                'slug' => 'client-success-stories',
                'description' => 'Success stories and testimonials from our clients',
                'status' => true,
                'sort_order' => 5
            ]);
            Category::create([
                'name' => 'News & Updates',
                'slug' => 'news-updates',
                'description' => 'Latest news and updates from Geetee Management Services',
                'status' => true,
                'sort_order' => 6
            ]);
        }

        // Ensure we have contextually relevant admins
        if (Admin::count() === 0) {
            Admin::create([
                'name' => 'Geetee Management',
                'email' => 'geeteemanagement@gmail.com',
                'password' => bcrypt('password'),
                'status' => 'active'
            ]);
            Admin::create([
                'name' => 'Tax Specialist',
                'email' => 'tax@geeteemanagement.com',
                'password' => bcrypt('password'),
                'status' => 'active'
            ]);
            Admin::create([
                'name' => 'Immigration Consultant',
                'email' => 'immigration@geeteemanagement.com',
                'password' => bcrypt('password'),
                'status' => 'active'
            ]);
        }

        // Create 25 published blog posts
        Post::factory()
            ->count(25)
            ->published()
            ->create();

        // Create 8 featured blog posts
        Post::factory()
            ->count(8)
            ->featured()
            ->published()
            ->create();

        // Create 5 popular blog posts
        Post::factory()
            ->count(5)
            ->popular()
            ->published()
            ->create();

        // Create 7 draft blog posts
        Post::factory()
            ->count(7)
            ->draft()
            ->create();

        // Create some archived posts
        Post::factory()
            ->count(3)
            ->create([
                'status' => 'archived'
            ]);
    }
}