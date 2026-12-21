<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AboutController extends Controller
{
    public function index()
    {
        $companyInfo = $this->getCompanyInfo();
        
        // Get features data
        $features = $this->getFeatures();
        
        // Get statistics/achievements
        $statistics = $this->getStatistics();
        
        $services = $this->getServices();
        
        // Get company values
        $values = $this->getCompanyValues();
        
        // Get why choose us reasons
        $whyChooseUs = $this->getWhyChooseUs();
        
        // Get testimonials
        $testimonials = $this->getTestimonials();
        
        // Get certifications
        $certifications = $this->getCertifications();

        $team = Team::all();
        
        return view('about', compact('companyInfo', 'team', 'features', 'statistics', 'services', 'values', 'whyChooseUs', 'testimonials', 'certifications'));
    }
    
    private function getCompanyInfo()
    {
        // Dynamically sourced from Settings with sensible defaults
        return [
            'name' => Setting::get('site_name', 'Geetee Management Services'),
            'full_name' => Setting::get('about_full_name', 'Geetee Management Services LLC'),
            'location' => Setting::get('about_location', 'Windsor Mill, MD'),
            'founded' => Setting::get('about_founded', '2022'),
            'tagline' => Setting::get('about_tagline', 'Always Going the Extra Mile: Building Lasting Customer Relationships'),
            'description' => Setting::get('about_description_content', 'Located in the heart of Windsor Mill, Maryland, we are dedicated to providing comprehensive, reliable, and personalized services to individuals, families, and businesses. With a commitment to excellence and customer satisfaction, our team of experienced professionals ensures that every client receives tailored support to navigate complex financial, legal, and administrative processes.'),
            'mission' => Setting::get('about_mission_content', 'Geetee Management Services LLC was founded in 2022 with a mission to empower families and individuals through expert guidance in tax and everyday administrative needs. As a non-profit organization dedicated to human services, we combine professional expertise with a passion for community support.'),
            'vision' => Setting::get('about_vision_content', 'We believe in transparency, integrity, and innovation. From helping families secure financial protection to assisting with everyday administrative needs, we handle each case with the utmost care.'),
            'address' => Setting::get('site_address', '8310 Liberty Road, Windsor Mill, MD 21244'),
            'phone' => Setting::get('contact_phone', '410-929-9388'),
            'cell' => Setting::get('about_cell', '857-472-4847'),
            'email' => Setting::get('contact_email', 'geeteemanagement@gmail.com'),
            'hours' => Setting::get('about_hours', 'Monday–Friday, 9 AM–6 PM'),
            'type' => Setting::get('about_type', 'Non-profit organization dedicated to human services'),
            'community_focus' => Setting::get('about_community_focus_content', 'Proudly serving the Windsor Mill community and beyond since 2022'),
        ];
    }
    
    private function getFeatures()
    {
        return $this->decodeJsonSetting('about_features_json', [
            [
                'title' => 'Accredited by the industry',
                'description' => 'Industry accreditation is a mark of credibility, professionalism, and excellence. It signifies that a business, organization meets the highest standards.',
                'icon' => 'accredited'
            ],
            [
                'title' => 'Truthfulness & strong ethics',
                'description' => 'In today\'s competitive business world, trust is a key factor when choosing an agency to work with. A trusted agency builds lasting relationships.',
                'icon' => 'ethics'
            ],
            [
                'title' => 'Reducing expenses',
                'description' => 'Cost-saving is crucial of financial management for businesses and individuals. Whether you are running a startup or managing personal finances.',
                'icon' => 'expenses'
            ]
        ]);
    }
    
    private function getStatistics()
    {
        return $this->decodeJsonSetting('about_statistics_json', [
            [
                'number' => '15',
                'label' => 'Awards for excellent consulting service',
                'suffix' => ''
            ],
            [
                'number' => '136',
                'label' => 'Satisfied clients served',
                'suffix' => '+'
            ]
        ]);
    }
    
    private function getServices()
    {
        return $this->decodeJsonSetting('about_services_json', [
            [
                'title' => 'Tax Preparation and Filing',
                'description' => 'We specialize in professional income tax preparation and online tax filing for individuals, families, and small businesses. Our experts ensure you get your maximum tax refund guaranteed by identifying all eligible deductions, credits, and incentives.',
                'icon' => 'financial',
                'details' => [
                    'Federal and state tax returns',
                    'E-filing for faster refunds',
                    'Audit support and representation',
                    'Tax planning consultations',
                    'Complex situations handling'
                ]
            ],
            [
                'title' => 'Financial Protection Strategies with Life Insurance',
                'description' => 'Protect your family\'s future with our tailored life insurance solutions. We work with top providers to offer strategies that provide financial security in times of need.',
                'icon' => 'protection',
                'details' => [
                    'Term life, whole life, and universal life insurance',
                    'Needs assessment for coverage amounts',
                    'Policy comparisons from multiple carriers',
                    'Estate planning integration',
                    'Ongoing policy reviews'
                ]
            ],
            [
                'title' => 'Tag and Title Services',
                'description' => 'Skip the long lines at the Maryland Motor Vehicle Administration (MVA). We offer fast, convenient, and affordable tag and title services right here in Maryland, open five days a week.',
                'icon' => 'vehicle',
                'details' => [
                    'Vehicle registration renewals',
                    'Title transfers for sales, gifts, or inheritance',
                    'Duplicate titles and tags',
                    'Handicap placards and specialty plates',
                    'MDOT-compliant services for commercial vehicles'
                ]
            ],
            [
                'title' => 'FBI Fingerprinting and Notary Services',
                'description' => 'Available Monday through Friday from 9 a.m. to 6 p.m., our FBI fingerprinting and notary services are secure and professional.',
                'icon' => 'notary',
                'details' => [
                    'Electronic fingerprinting for background checks',
                    'Submissions to FBI and state agencies',
                    'Document notarization services',
                    'Mobile notary options available',
                    'Walk-ins welcome during business hours'
                ]
            ],
            [
                'title' => 'Professional Photography',
                'description' => 'Capture your special moments with our in-house professional photographer specializing in event and commercial photography.',
                'icon' => 'photography',
                'details' => [
                    'Event coverage: Weddings, birthdays, corporate events',
                    'Commercial shoots: Product photography, headshots, real estate',
                    'Photo editing and digital delivery',
                    'Custom packages tailored to your budget'
                ]
            ],
            [
                'title' => 'Copy, Print, and Scan Services',
                'description' => 'Convenient on-site black and white printing, copying, and scanning for all your document needs.',
                'icon' => 'printing',
                'details' => [
                    'High-volume copying and printing',
                    'Scanning to digital formats (PDF, JPEG)',
                    'Binding and laminating options',
                    'Self-service or assisted use'
                ]
            ]
        ]);
    }
    
    private function getCompanyValues()
    {
        return $this->decodeJsonSetting('about_values_json', [
            [
                'title' => 'Integrity',
                'description' => 'Honest and ethical practices in every interaction.'
            ],
            [
                'title' => 'Excellence',
                'description' => 'Striving for the highest standards in service delivery.'
            ],
            [
                'title' => 'Empathy',
                'description' => 'Understanding and addressing your unique needs.'
            ],
            [
                'title' => 'Innovation',
                'description' => 'Utilizing the latest tools and methods for better results.'
            ]
        ]);
    }
    
    private function getWhyChooseUs()
    {
        return $this->decodeJsonSetting('about_why_choose_us_json', [
            [
                'title' => 'Expertise and Reliability',
                'description' => 'Our certified professionals bring years of experience in tax preparation, financial consulting, and related fields.'
            ],
            [
                'title' => 'Convenience',
                'description' => 'One-stop shop for a wide range of services, saving you time and effort.'
            ],
            [
                'title' => 'Affordability',
                'description' => 'Competitive pricing with no hidden fees, ensuring value for every service.'
            ],
            [
                'title' => 'Customer-Centric Approach',
                'description' => 'We prioritize building long-term relationships through personalized service and going the extra mile.'
            ],
            [
                'title' => 'Community Focus',
                'description' => 'Proudly serving the Windsor Mill community and beyond since 2022.'
            ]
        ]);
    }
    
    private function getTestimonials()
    {
        return $this->decodeJsonSetting('about_testimonials_json', [
            [
                'content' => 'My family finally got our work permit approved and delivered through Geetee after so much frustration with another firm.',
                'author' => 'A.O.',
                'role' => 'Client'
            ],
            [
                'content' => 'They have a superb turnaround time in preparation of documents.',
                'author' => 'A.J.',
                'role' => 'Client'
            ]
        ]);
    }
    
    private function getCertifications()
    {
        return $this->decodeJsonSetting('about_certifications_json', [
            'Tax Preparation (Comptroller Certification)',
            'Notary Public',
            'FBI Fingerprinting Services'
        ]);
    }

    private function decodeJsonSetting(string $key, array $default)
    {
        $raw = Setting::get($key);
        if (!$raw) {
            return $default;
        }
        try {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}
