<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Tax Preparation and Filing',
                'slug' => 'tax-preparation-filing',
                'short_description' => 'Professional income tax preparation and online tax filing for individuals, families, and small businesses with maximum refund guarantee.',
                'description' => 'We specialize in professional income tax preparation and online tax filing for individuals, families, and small businesses. Our experts ensure you get your maximum tax refund guaranteed by identifying all eligible deductions, credits, and incentives. Whether it\'s your first time filing or you need help with back taxes, our team uses secure, IRS-approved software to make the process seamless and stress-free.',
                'features' => json_encode([
                    'Federal and state tax returns',
                    'E-filing for faster refunds',
                    'Audit support and representation',
                    'Tax planning consultations to minimize future liabilities',
                    'Handling complex situations like self-employment, investments, or rental properties'
                ]),
                'icon' => 'fas fa-calculator',
                'image' => 'assets/images/service/tax-preparation.jpg',
                'status' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'meta_title' => 'Professional Tax Preparation Services - Geetee Management',
                'meta_description' => 'Expert tax preparation and filing services with maximum refund guarantee. Federal and state returns, e-filing, audit support.',
                'meta_keywords' => 'tax preparation, tax filing, tax refund, IRS, federal tax, state tax'
            ],
            [
                'title' => 'Immigration Document Preparation',
                'slug' => 'immigration-document-preparation',
                'short_description' => 'Non-attorney assistance with preparing and organizing immigration documents for visas, work permits, green cards, and citizenship.',
                'description' => 'As a leading immigration consulting firm, we provide non-attorney assistance with preparing and organizing immigration documents. Our services help streamline applications for visas, work permits, green cards, and citizenship, reducing frustration and delays. Note: We do not provide legal advice; for complex cases, we recommend consulting a licensed attorney.',
                'features' => json_encode([
                    'Form preparation for USCIS submissions (I-130, I-485, N-400)',
                    'Document review and organization',
                    'Guidance on required evidence and translations',
                    'Support for family-based, employment-based, and adjustment of status applications',
                    'Assistance with renewals and extensions'
                ]),
                'icon' => 'fas fa-passport',
                'image' => 'assets/images/service/immigration.jpg',
                'status' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'meta_title' => 'Immigration Document Preparation Services - Geetee Management',
                'meta_description' => 'Professional immigration document preparation for visas, work permits, green cards, and citizenship applications.',
                'meta_keywords' => 'immigration, visa, green card, citizenship, USCIS, work permit'
            ],
            [
                'title' => 'Financial Protection with Life Insurance',
                'slug' => 'financial-protection-life-insurance',
                'short_description' => 'Protect your family\'s future with tailored life insurance solutions from top providers for financial security.',
                'description' => 'Protect your family\'s future with our tailored life insurance solutions. We work with top providers to offer strategies that provide financial security in times of need. Our goal is to give you peace of mind, knowing your loved ones are protected against life\'s uncertainties.',
                'features' => json_encode([
                    'Term life, whole life, and universal life insurance options',
                    'Needs assessment to determine coverage amounts',
                    'Policy comparisons and quotes from multiple carriers',
                    'Integration with estate planning and retirement strategies',
                    'Ongoing policy reviews to ensure continued relevance'
                ]),
                'icon' => 'fas fa-shield-alt',
                'image' => 'assets/images/service/life-insurance.jpg',
                'status' => true,
                'is_featured' => true,
                'sort_order' => 3,
                'meta_title' => 'Life Insurance and Financial Protection - Geetee Management',
                'meta_description' => 'Comprehensive life insurance solutions to protect your family\'s financial future with term, whole, and universal life options.',
                'meta_keywords' => 'life insurance, financial protection, term life, whole life, estate planning'
            ],
            [
                'title' => 'Tag and Title Services',
                'slug' => 'tag-title-services',
                'short_description' => 'Fast, convenient, and affordable Maryland MVA tag and title services, open five days a week.',
                'description' => 'Skip the long lines at the Maryland Motor Vehicle Administration (MVA). We offer fast, convenient, and affordable tag and title services right here in Maryland, open five days a week. With our efficient process, you can handle everything in one visit, often same-day.',
                'features' => json_encode([
                    'Vehicle registration renewals',
                    'Title transfers for sales, gifts, or inheritance',
                    'Duplicate titles and tags',
                    'Handicap placards and specialty plates',
                    'MDOT-compliant services for commercial vehicles'
                ]),
                'icon' => 'fas fa-car',
                'image' => 'assets/images/service/tag-title.jpg',
                'status' => true,
                'is_featured' => false,
                'sort_order' => 4,
                'meta_title' => 'Maryland Tag and Title Services - Geetee Management',
                'meta_description' => 'Fast and convenient Maryland MVA tag and title services. Vehicle registration, title transfers, and more.',
                'meta_keywords' => 'tag and title, MVA, vehicle registration, title transfer, Maryland'
            ],
            [
                'title' => 'FBI Fingerprinting and Notary Services',
                'slug' => 'fbi-fingerprinting-notary-services',
                'short_description' => 'Secure FBI fingerprinting and professional notary services available Monday through Friday, 9 AM to 6 PM.',
                'description' => 'Available Monday through Friday from 9 a.m. to 6 p.m., our FBI fingerprinting and notary services are secure and professional. We ensure compliance with all legal standards for accuracy and confidentiality.',
                'features' => json_encode([
                    'Electronic fingerprinting for background checks',
                    'Submissions to FBI and state agencies',
                    'Ideal for employment, licensing, immigration, or adoption',
                    'Document notarization for affidavits, powers of attorney, and more',
                    'Mobile notary options available upon request',
                    'Walk-ins welcome during business hours'
                ]),
                'icon' => 'fas fa-fingerprint',
                'image' => 'assets/images/service/fingerprinting.jpg',
                'status' => true,
                'is_featured' => false,
                'sort_order' => 5,
                'meta_title' => 'FBI Fingerprinting and Notary Services - Geetee Management',
                'meta_description' => 'Professional FBI fingerprinting and notary services for background checks, employment, licensing, and legal documents.',
                'meta_keywords' => 'FBI fingerprinting, notary services, background check, notarization'
            ],
            [
                'title' => 'Professional Photography',
                'slug' => 'professional-photography',
                'short_description' => 'Capture your special moments with our in-house professional photographer specializing in event and commercial photography.',
                'description' => 'Capture your special moments with our in-house professional photographer specializing in event and commercial photography. Our photographer uses high-quality equipment to deliver stunning results that tell your story.',
                'features' => json_encode([
                    'Event coverage: Weddings, birthdays, corporate events',
                    'Commercial shoots: Product photography, headshots, real estate',
                    'Photo editing and digital delivery',
                    'Custom packages tailored to your budget and needs'
                ]),
                'icon' => 'fas fa-camera',
                'image' => 'assets/images/service/photography.jpg',
                'status' => true,
                'is_featured' => false,
                'sort_order' => 6,
                'meta_title' => 'Professional Photography Services - Geetee Management',
                'meta_description' => 'Professional event and commercial photography services with custom packages for weddings, corporate events, and more.',
                'meta_keywords' => 'professional photography, event photography, commercial photography, wedding photography'
            ],
            [
                'title' => 'Copy, Print, and Scan Services',
                'slug' => 'copy-print-scan-services',
                'short_description' => 'Convenient on-site black and white printing, copying, and scanning for all your document needs.',
                'description' => 'Convenient on-site black and white printing, copying, and scanning for all your document needs. Perfect for business documents, school projects, or personal use—affordable rates with quick turnaround.',
                'features' => json_encode([
                    'High-volume copying and printing',
                    'Scanning to digital formats (PDF, JPEG)',
                    'Binding and laminating options',
                    'Self-service or assisted use'
                ]),
                'icon' => 'fas fa-print',
                'image' => 'assets/images/service/printing.jpg',
                'status' => true,
                'is_featured' => false,
                'sort_order' => 7,
                'meta_title' => 'Copy, Print, and Scan Services - Geetee Management',
                'meta_description' => 'Professional copying, printing, and scanning services with binding and laminating options for all document needs.',
                'meta_keywords' => 'printing services, copying, scanning, document services, binding, laminating'
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
