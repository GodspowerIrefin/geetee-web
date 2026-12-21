<?php

namespace Database\Seeders;

use App\Models\ProjectType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectTypes = [
            [
                'name' => 'Tax Consultation',
                'slug' => 'tax-consultation',
                'description' => 'Comprehensive tax planning and consultation services for individuals and businesses',
                'color' => '#28a745',
                'icon' => 'fa-calculator',
                'sort_order' => 1,
            ],
            [
                'name' => 'Document Preparation',
                'slug' => 'document-preparation',
                'description' => 'Professional preparation of immigration and legal documents',
                'color' => '#007bff',
                'icon' => 'fa-file-alt',
                'sort_order' => 2,
            ],
            [
                'name' => 'Financial Planning',
                'slug' => 'financial-planning',
                'description' => 'Life insurance and financial protection strategy development',
                'color' => '#17a2b8',
                'icon' => 'fa-chart-line',
                'sort_order' => 3,
            ],
            [
                'name' => 'Administrative Services',
                'slug' => 'administrative-services',
                'description' => 'Tag and title services, notary, and other administrative support',
                'color' => '#ffc107',
                'icon' => 'fa-clipboard-list',
                'sort_order' => 4,
            ],
            [
                'name' => 'Background Verification',
                'slug' => 'background-verification',
                'description' => 'FBI fingerprinting and background check services',
                'color' => '#6f42c1',
                'icon' => 'fa-fingerprint',
                'sort_order' => 5,
            ],
            [
                'name' => 'Photography Services',
                'slug' => 'photography-services',
                'description' => 'Professional event and commercial photography',
                'color' => '#e83e8c',
                'icon' => 'fa-camera',
                'sort_order' => 6,
            ],
            [
                'name' => 'Business Consulting',
                'slug' => 'business-consulting',
                'description' => 'Strategic business advice and consulting services',
                'color' => '#fd7e14',
                'icon' => 'fa-briefcase',
                'sort_order' => 7,
            ],
            [
                'name' => 'Compliance Support',
                'slug' => 'compliance-support',
                'description' => 'Regulatory compliance and audit support services',
                'color' => '#20c997',
                'icon' => 'fa-shield-alt',
                'sort_order' => 8,
            ],
            [
                'name' => 'Client Onboarding',
                'slug' => 'client-onboarding',
                'description' => 'New client setup and onboarding processes',
                'color' => '#6c757d',
                'icon' => 'fa-user-plus',
                'sort_order' => 9,
            ],
            [
                'name' => 'Annual Review',
                'slug' => 'annual-review',
                'description' => 'Yearly service reviews and planning sessions',
                'color' => '#dc3545',
                'icon' => 'fa-calendar-check',
                'sort_order' => 10,
            ],
        ];

        foreach ($projectTypes as $projectType) {
            ProjectType::updateOrCreate(
                ['slug' => $projectType['slug']],
                $projectType
            );
        }
    }
}