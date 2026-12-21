<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Project;
use Carbon\Carbon;

class ProjectServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, create services based on requirements.md
        $services = [
            [
                'title' => 'Tax Preparation and Filing',
                'slug' => 'tax-preparation-filing',
                'description' => 'Professional income tax preparation and online tax filing for individuals, families, and small businesses. Our experts ensure you get your maximum tax refund guaranteed by identifying all eligible deductions, credits, and incentives.',
                'short_description' => 'Professional tax preparation and filing services with maximum refund guarantee.',
                'features' => [
                    'Federal and state tax returns',
                    'E-filing for faster refunds',
                    'Audit support and representation',
                    'Tax planning consultations',
                    'Complex situations handling'
                ],
                'status' => true,
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Immigration Document Preparation',
                'slug' => 'immigration-document-preparation',
                'description' => 'Non-attorney assistance with preparing and organizing immigration documents. Our services help streamline applications for visas, work permits, green cards, and citizenship, reducing frustration and delays.',
                'short_description' => 'Expert immigration document preparation and organization services.',
                'features' => [
                    'USCIS form preparation',
                    'Document review and organization',
                    'Translation guidance',
                    'Family-based applications',
                    'Employment-based applications'
                ],
                'status' => true,
                'is_featured' => true,
                'sort_order' => 2
            ],
            [
                'title' => 'Financial Protection with Life Insurance',
                'slug' => 'financial-protection-life-insurance',
                'description' => 'Protect your family\'s future with our tailored life insurance solutions. We work with top providers to offer strategies that provide financial security in times of need.',
                'short_description' => 'Comprehensive life insurance and financial protection strategies.',
                'features' => [
                    'Term, whole, and universal life insurance',
                    'Needs assessment',
                    'Policy comparisons',
                    'Estate planning integration',
                    'Ongoing policy reviews'
                ],
                'status' => true,
                'is_featured' => true,
                'sort_order' => 3
            ],
            [
                'title' => 'Tag and Title Services',
                'slug' => 'tag-title-services',
                'description' => 'Skip the long lines at the Maryland Motor Vehicle Administration (MVA). We offer fast, convenient, and affordable tag and title services right here in Maryland, open five days a week.',
                'short_description' => 'Fast and convenient Maryland MVA tag and title services.',
                'features' => [
                    'Vehicle registration renewals',
                    'Title transfers',
                    'Duplicate titles and tags',
                    'Handicap placards',
                    'Commercial vehicle services'
                ],
                'status' => true,
                'is_featured' => false,
                'sort_order' => 4
            ],
            [
                'title' => 'FBI Fingerprinting and Notary Services',
                'slug' => 'fbi-fingerprinting-notary',
                'description' => 'Secure and professional FBI fingerprinting and notary services available Monday through Friday from 9 a.m. to 6 p.m.',
                'short_description' => 'Professional FBI fingerprinting and notary services.',
                'features' => [
                    'Electronic fingerprinting',
                    'Background check submissions',
                    'Document notarization',
                    'Mobile notary options',
                    'Walk-ins welcome'
                ],
                'status' => true,
                'is_featured' => false,
                'sort_order' => 5
            ],
            [
                'title' => 'Professional Photography',
                'slug' => 'professional-photography',
                'description' => 'Capture your special moments with our in-house professional photographer specializing in event and commercial photography.',
                'short_description' => 'Professional event and commercial photography services.',
                'features' => [
                    'Event coverage',
                    'Commercial shoots',
                    'Photo editing',
                    'Digital delivery',
                    'Custom packages'
                ],
                'status' => true,
                'is_featured' => false,
                'sort_order' => 6
            ],
            [
                'title' => 'Copy, Print, and Scan Services',
                'slug' => 'copy-print-scan-services',
                'description' => 'Convenient on-site black and white printing, copying, and scanning for all your document needs.',
                'short_description' => 'On-site printing, copying, and scanning services.',
                'features' => [
                    'High-volume copying',
                    'Digital scanning',
                    'Binding and laminating',
                    'Self-service options',
                    'Quick turnaround'
                ],
                'status' => true,
                'is_featured' => false,
                'sort_order' => 7
            ]
        ];

        // Create services
        foreach ($services as $serviceData) {
            Service::updateOrCreate(
                ['slug' => $serviceData['slug']],
                $serviceData
            );
        }

        // Now create projects related to these services
        $taxService = Service::where('slug', 'tax-preparation-filing')->first();
        $immigrationService = Service::where('slug', 'immigration-document-preparation')->first();
        $insuranceService = Service::where('slug', 'financial-protection-life-insurance')->first();
        $mvService = Service::where('slug', 'tag-title-services')->first();
        $fingerprintService = Service::where('slug', 'fbi-fingerprinting-notary')->first();
        $photoService = Service::where('slug', 'professional-photography')->first();
        $printService = Service::where('slug', 'copy-print-scan-services')->first();

        $projects = [
            // Tax Preparation Projects
            [
                'service_id' => $taxService->id,
                'title' => 'Small Business Tax Optimization System',
                'slug' => 'small-business-tax-optimization',
                'description' => 'Developed a comprehensive tax optimization system for small businesses to maximize deductions and ensure compliance with current tax regulations. The system includes automated calculation of business expenses, depreciation schedules, and quarterly tax planning.',
                'short_description' => 'Comprehensive tax optimization system for small businesses with automated calculations.',
                'client_name' => 'Local Small Business Association',
                'project_type' => 'consulting',
                'status' => 'completed',
                'start_date' => Carbon::parse('2024-01-15'),
                'end_date' => Carbon::parse('2024-04-15'),
                'budget' => 15000.00,
                'technologies' => ['Excel', 'QuickBooks Integration', 'Tax Software APIs', 'Financial Analysis'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1
            ],
            [
                'service_id' => $taxService->id,
                'title' => 'Individual Tax Return Processing Platform',
                'slug' => 'individual-tax-return-platform',
                'description' => 'Created a streamlined platform for processing individual tax returns with automated error checking, maximum refund calculations, and secure document management. Reduced processing time by 60% while ensuring accuracy.',
                'short_description' => 'Streamlined platform for individual tax returns with automated processing.',
                'client_name' => 'Geetee Management Services',
                'project_type' => 'web',
                'status' => 'completed',
                'start_date' => Carbon::parse('2023-10-01'),
                'end_date' => Carbon::parse('2024-02-28'),
                'budget' => 25000.00,
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'IRS APIs', 'Secure File Storage'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 2
            ],

            // Immigration Projects
            [
                'service_id' => $immigrationService->id,
                'title' => 'USCIS Form Management System',
                'slug' => 'uscis-form-management-system',
                'description' => 'Developed a comprehensive system for managing USCIS forms including I-130, I-485, and N-400 applications. Features document checklist automation, deadline tracking, and client communication portal.',
                'short_description' => 'Comprehensive USCIS form management with automated checklists and tracking.',
                'client_name' => 'Immigration Services Network',
                'project_type' => 'web',
                'status' => 'completed',
                'start_date' => Carbon::parse('2024-03-01'),
                'end_date' => Carbon::parse('2024-08-15'),
                'budget' => 35000.00,
                'technologies' => ['React', 'Node.js', 'PostgreSQL', 'Document Management', 'Email Automation'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 3
            ],
            [
                'service_id' => $immigrationService->id,
                'title' => 'Immigration Document Translation Portal',
                'slug' => 'immigration-document-translation',
                'description' => 'Built a secure portal for managing immigration document translations with certified translator network integration, quality assurance workflows, and client approval processes.',
                'short_description' => 'Secure portal for immigration document translations with quality assurance.',
                'client_name' => 'Certified Translation Services',
                'project_type' => 'web',
                'status' => 'active',
                'start_date' => Carbon::parse('2024-09-01'),
                'end_date' => Carbon::parse('2024-12-31'),
                'budget' => 20000.00,
                'technologies' => ['PHP', 'MySQL', 'Document Security', 'Translation APIs', 'Workflow Management'],
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 4
            ],

            // Financial Protection Projects
            [
                'service_id' => $insuranceService->id,
                'title' => 'Life Insurance Needs Assessment Tool',
                'slug' => 'life-insurance-needs-assessment',
                'description' => 'Created an interactive tool for assessing life insurance needs based on family situation, income, debts, and future goals. Includes policy comparison features and premium calculators.',
                'short_description' => 'Interactive tool for life insurance needs assessment and policy comparison.',
                'client_name' => 'Financial Protection Alliance',
                'project_type' => 'web',
                'status' => 'completed',
                'start_date' => Carbon::parse('2024-02-01'),
                'end_date' => Carbon::parse('2024-06-30'),
                'budget' => 18000.00,
                'technologies' => ['JavaScript', 'Chart.js', 'Insurance APIs', 'Financial Calculations', 'PDF Generation'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 5
            ],

            // Tag and Title Projects
            [
                'service_id' => $mvService->id,
                'title' => 'Maryland MVA Services Portal',
                'slug' => 'maryland-mva-services-portal',
                'description' => 'Developed a customer portal for Maryland MVA services including vehicle registration renewals, title transfers, and appointment scheduling. Integrated with state systems for real-time processing.',
                'short_description' => 'Customer portal for Maryland MVA services with real-time processing.',
                'client_name' => 'Maryland Vehicle Services',
                'project_type' => 'web',
                'status' => 'completed',
                'start_date' => Carbon::parse('2024-05-01'),
                'end_date' => Carbon::parse('2024-09-15'),
                'budget' => 30000.00,
                'technologies' => ['Laravel', 'Vue.js', 'State APIs', 'Payment Processing', 'Document Generation'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 6
            ],

            // Fingerprinting and Notary Projects
            [
                'service_id' => $fingerprintService->id,
                'title' => 'Digital Fingerprinting Management System',
                'slug' => 'digital-fingerprinting-management',
                'description' => 'Built a comprehensive system for managing digital fingerprinting appointments, FBI submissions, and background check tracking. Includes secure data handling and compliance features.',
                'short_description' => 'Comprehensive digital fingerprinting management with secure data handling.',
                'client_name' => 'Security Services Group',
                'project_type' => 'web',
                'status' => 'active',
                'start_date' => Carbon::parse('2024-07-01'),
                'end_date' => Carbon::parse('2024-11-30'),
                'budget' => 22000.00,
                'technologies' => ['PHP', 'MySQL', 'Biometric APIs', 'Security Compliance', 'Appointment Scheduling'],
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 7
            ],

            // Photography Projects
            [
                'service_id' => $photoService->id,
                'title' => 'Event Photography Portfolio Platform',
                'slug' => 'event-photography-portfolio',
                'description' => 'Created a stunning portfolio platform for showcasing event and commercial photography work. Features client galleries, booking system, and automated delivery of edited photos.',
                'short_description' => 'Portfolio platform for event photography with client galleries and booking.',
                'client_name' => 'Professional Photographers Network',
                'project_type' => 'web',
                'status' => 'completed',
                'start_date' => Carbon::parse('2024-04-01'),
                'end_date' => Carbon::parse('2024-07-31'),
                'budget' => 16000.00,
                'technologies' => ['WordPress', 'Custom PHP', 'Image Processing', 'Gallery Management', 'Booking System'],
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 8
            ]
        ];

        // Create projects
        foreach ($projects as $projectData) {
            Project::updateOrCreate(
                ['slug' => $projectData['slug']],
                $projectData
            );
        }
    }
}
