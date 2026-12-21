<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Certification;

class CertificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $certifications = [
            [
                'title' => 'AWS Certified Solutions Architect',
                'description' => 'Professional certification demonstrating expertise in designing distributed systems on Amazon Web Services.',
                'issuer' => 'Amazon Web Services',
                'issue_date' => '2023-06-15',
                'expiry_date' => '2026-06-15',
                'certificate_number' => 'AWS-CSA-2023-001',
                'verification_url' => 'https://aws.amazon.com/verification/AWS-CSA-2023-001',
                'status' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Google Cloud Professional Developer',
                'description' => 'Certification validating skills in developing scalable applications on Google Cloud Platform.',
                'issuer' => 'Google Cloud',
                'issue_date' => '2023-08-20',
                'expiry_date' => '2025-08-20',
                'certificate_number' => 'GCP-PD-2023-002',
                'verification_url' => 'https://cloud.google.com/certification/verify/GCP-PD-2023-002',
                'status' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Microsoft Azure Fundamentals',
                'description' => 'Foundation-level certification covering core Azure services and concepts.',
                'issuer' => 'Microsoft',
                'issue_date' => '2023-04-10',
                'expiry_date' => null,
                'certificate_number' => 'AZ-900-2023-003',
                'verification_url' => 'https://docs.microsoft.com/en-us/learn/certifications/verify/AZ-900-2023-003',
                'status' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Certified Kubernetes Administrator',
                'description' => 'Hands-on certification demonstrating skills in Kubernetes cluster administration.',
                'issuer' => 'Cloud Native Computing Foundation',
                'issue_date' => '2023-09-05',
                'expiry_date' => '2026-09-05',
                'certificate_number' => 'CKA-2023-004',
                'verification_url' => 'https://training.linuxfoundation.org/certification/verify/CKA-2023-004',
                'status' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Laravel Certified Developer',
                'description' => 'Professional certification in Laravel PHP framework development and best practices.',
                'issuer' => 'Laravel LLC',
                'issue_date' => '2023-07-12',
                'expiry_date' => '2025-07-12',
                'certificate_number' => 'LARAVEL-2023-005',
                'verification_url' => 'https://laravel.com/certification/verify/LARAVEL-2023-005',
                'status' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($certifications as $certification) {
            Certification::create($certification);
        }
    }
}
