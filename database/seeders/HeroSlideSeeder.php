<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HeroSlide;

class HeroSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HeroSlide::create([
            'title' => 'Professional Tax & Immigration Services',
            'subtitle' => 'for your success.',
            'description' => 'Expert guidance in tax preparation, immigration consulting, notary services, and more. We provide comprehensive solutions to help you navigate complex processes with confidence.',
            'button_text' => 'Schedule a free consultation',
            'button_url' => '/contact',
            'contact_text' => 'Schedule a consultation to discuss your needs and goals today',
            'background_image' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroSlide::create([
            'title' => 'Comprehensive Immigration',
            'subtitle' => 'consulting services.',
            'description' => 'From visa applications to citizenship processes, we provide expert non-attorney assistance to help you navigate your immigration journey successfully.',
            'button_text' => 'Get Immigration Help',
            'button_url' => '/contact',
            'contact_text' => 'Ready to start your immigration journey? Contact us today',
            'background_image' => null,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        HeroSlide::create([
            'title' => 'Expert Tax Preparation',
            'subtitle' => 'maximize your returns.',
            'description' => 'Professional tax services for individuals and businesses. We ensure accuracy, maximize deductions, and help you stay compliant with tax regulations.',
            'button_text' => 'Book Tax Service',
            'button_url' => '/contact',
            'contact_text' => 'Tax season approaching? Let our experts handle your returns',
            'background_image' => null,
            'sort_order' => 3,
            'is_active' => true,
        ]);
    }
}
