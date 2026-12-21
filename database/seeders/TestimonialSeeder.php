<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create testimonials for Geetee Management Services
        $specificTestimonials = [
            [
                'name' => 'A.O.',
                'position' => 'Client',
                'company' => null,
                'testimonial' => 'My family finally got our work permit approved and delivered through Geetee after so much frustration with another immigration firm. Their attention to detail and professional guidance made all the difference in our case.',
                'rating' => 5,
                'status' => true,
                'featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'A.J.',
                'position' => 'Client',
                'company' => null,
                'testimonial' => 'They have a superb turnaround time in preparation of immigration documents. The team at Geetee Management Services is incredibly efficient and thorough with their work.',
                'rating' => 5,
                'status' => true,
                'featured' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Maria Rodriguez',
                'position' => 'Small Business Owner',
                'company' => 'Rodriguez Catering',
                'testimonial' => 'Geetee Management Services has been handling my business taxes for two years now. They always find deductions I never knew about and their service is professional and affordable. I highly recommend them!',
                'rating' => 5,
                'status' => true,
                'featured' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'James Thompson',
                'position' => 'Retiree',
                'company' => null,
                'testimonial' => 'The life insurance consultation was excellent. They took time to understand my family\'s needs and found a policy that fits perfectly within our budget. Great customer service!',
                'rating' => 5,
                'status' => true,
                'featured' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Sarah Johnson',
                'position' => 'Working Mother',
                'company' => null,
                'testimonial' => 'I was dreading dealing with the MVA for my car registration, but Geetee made it so easy! Same-day service and no long lines. They truly go the extra mile for their customers.',
                'rating' => 5,
                'status' => true,
                'featured' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Michael Chen',
                'position' => 'IT Professional',
                'company' => 'Tech Solutions Inc.',
                'testimonial' => 'Needed FBI fingerprinting for a new job and they handled everything professionally and quickly. The electronic fingerprinting was much faster than I expected. Excellent service!',
                'rating' => 4,
                'status' => true,
                'featured' => false,
                'sort_order' => 6
            ],
            [
                'name' => 'Linda Washington',
                'position' => 'Nurse',
                'company' => 'Baltimore General Hospital',
                'testimonial' => 'The tax preparation service saved me so much time and stress. They explained everything clearly and got me a bigger refund than I expected. Will definitely be back next year!',
                'rating' => 4,
                'status' => true,
                'featured' => false,
                'sort_order' => 7
            ],
            [
                'name' => 'Robert Kim',
                'position' => 'Engineer',
                'company' => null,
                'testimonial' => 'Geetee helped my wife and me with our green card application documents. Their guidance was invaluable and they made sure everything was properly organized before submission. Highly professional team!',
                'rating' => 5,
                'status' => true,
                'featured' => false,
                'sort_order' => 8
            ],
            [
                'name' => 'Patricia Davis',
                'position' => 'Teacher',
                'company' => 'Baltimore County Schools',
                'testimonial' => 'I needed notary services for some important documents and they were so accommodating. Even offered mobile service when I couldn\'t make it to their office. Outstanding customer care!',
                'rating' => 4,
                'status' => true,
                'featured' => false,
                'sort_order' => 9
            ],
            [
                'name' => 'Carlos Mendez',
                'position' => 'Construction Supervisor',
                'company' => 'Mendez Construction',
                'testimonial' => 'Been using Geetee for my business and personal taxes for three years. They always deliver on time and their prices are very reasonable. No hidden fees, just honest service.',
                'rating' => 5,
                'status' => true,
                'featured' => false,
                'sort_order' => 10
            ]
        ];

        // Create the specific testimonials
        foreach ($specificTestimonials as $testimonialData) {
            Testimonial::create($testimonialData);
        }
    }
}