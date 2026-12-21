<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    /**
     * Get a setting value
     */
    public function get($key, $default = null)
    {
        return Setting::get($key, $default);
    }

    /**
     * Set a setting value
     */
    public function set($key, $value, $type = 'text', $group = 'general', $isPublic = false)
    {
        return Setting::set($key, $value, $type, $group, $isPublic);
    }

    /**
     * Get multiple settings
     */
    public function getMultiple(array $keys, $default = null)
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->get($key, $default);
        }
        return $result;
    }

    /**
     * Set multiple settings
     */
    public function setMultiple(array $settings, $group = 'general')
    {
        foreach ($settings as $key => $data) {
            if (is_array($data)) {
                $this->set(
                    $key,
                    $data['value'],
                    $data['type'] ?? 'text',
                    $data['group'] ?? $group,
                    $data['is_public'] ?? false
                );
            } else {
                $this->set($key, $data, 'text', $group);
            }
        }
    }

    /**
     * Get settings by group
     */
    public function getByGroup($group)
    {
        return Setting::getByGroup($group);
    }

    /**
     * Get all public settings for frontend
     */
    public function getPublicSettings()
    {
        return Setting::getPublicSettings();
    }

    /**
     * Get site configuration settings
     */
    public function getSiteConfig()
    {
        return $this->getByGroup('site');
    }

    /**
     * Get SEO settings
     */
    public function getSeoSettings()
    {
        return $this->getByGroup('seo');
    }

    /**
     * Get social media settings
     */
    public function getSocialSettings()
    {
        return $this->getByGroup('social');
    }

    /**
     * Get email settings
     */
    public function getEmailSettings()
    {
        return $this->getByGroup('email');
    }

    /**
     * Get theme settings
     */
    public function getThemeSettings()
    {
        return $this->getByGroup('theme');
    }

    /**
     * Initialize default settings
     */
    public function initializeDefaults()
    {
        $defaults = [
            // Site Settings
            'site_name' => ['value' => 'Geetee Management Services', 'type' => 'text', 'group' => 'site', 'is_public' => true],
            'site_description' => ['value' => 'Tax & Immigration Consulting Firm - Always Going the Extra Mile: Building Lasting Customer Relationships', 'type' => 'text', 'group' => 'site', 'is_public' => true],
            'site_logo' => ['value' => '', 'type' => 'file', 'group' => 'site', 'is_public' => true],
            'site_favicon' => ['value' => '', 'type' => 'file', 'group' => 'site', 'is_public' => true],
            'contact_email' => ['value' => 'geeteemanagement@gmail.com', 'type' => 'email', 'group' => 'site', 'is_public' => true],
            'contact_phone' => ['value' => '410-929-9388', 'type' => 'text', 'group' => 'site', 'is_public' => true],
            'site_address' => ['value' => '8310 Liberty Road, Windsor Mill, MD 21244', 'type' => 'textarea', 'group' => 'site', 'is_public' => true],

            // SEO Settings
            'seo_title' => ['value' => 'Geetee Management Services - Tax & Immigration Consulting', 'type' => 'text', 'group' => 'seo', 'is_public' => true],
            'seo_description' => ['value' => 'Professional tax preparation, immigration consulting, notary services, FBI fingerprinting, life insurance, and tag & title services in Windsor Mill, Maryland.', 'type' => 'textarea', 'group' => 'seo', 'is_public' => true],
            'seo_keywords' => ['value' => 'tax preparation, immigration consulting, notary services, FBI fingerprinting, life insurance, tag and title services, Windsor Mill Maryland, Geetee Management Services', 'type' => 'text', 'group' => 'seo', 'is_public' => true],
            'google_analytics_id' => ['value' => '', 'type' => 'text', 'group' => 'seo', 'is_public' => true],
            'google_tag_manager_id' => ['value' => '', 'type' => 'text', 'group' => 'seo', 'is_public' => true],

            // Social Media Settings
            'facebook_url' => ['value' => '', 'type' => 'url', 'group' => 'social', 'is_public' => true],
            'twitter_url' => ['value' => '', 'type' => 'url', 'group' => 'social', 'is_public' => true],
            'instagram_url' => ['value' => '', 'type' => 'url', 'group' => 'social', 'is_public' => true],
            'linkedin_url' => ['value' => '', 'type' => 'url', 'group' => 'social', 'is_public' => true],
            'youtube_url' => ['value' => '', 'type' => 'url', 'group' => 'social', 'is_public' => true],

            // Email Settings
            'smtp_host' => ['value' => '', 'type' => 'text', 'group' => 'email', 'is_public' => false],
            'smtp_port' => ['value' => '587', 'type' => 'integer', 'group' => 'email', 'is_public' => false],
            'smtp_username' => ['value' => '', 'type' => 'text', 'group' => 'email', 'is_public' => false],
            'smtp_password' => ['value' => '', 'type' => 'password', 'group' => 'email', 'is_public' => false],
            'mail_from_address' => ['value' => 'geeteemanagement@gmail.com', 'type' => 'email', 'group' => 'email', 'is_public' => false],
            'mail_from_name' => ['value' => 'Geetee Management Services', 'type' => 'text', 'group' => 'email', 'is_public' => false],

            // Theme Settings
            'primary_color' => ['value' => '#02134F', 'type' => 'color', 'group' => 'theme', 'is_public' => true],
            'secondary_color' => ['value' => '#6c757d', 'type' => 'color', 'group' => 'theme', 'is_public' => true],
            'font_family' => ['value' => 'Inter, sans-serif', 'type' => 'text', 'group' => 'theme', 'is_public' => true],
            'enable_dark_mode' => ['value' => false, 'type' => 'boolean', 'group' => 'theme', 'is_public' => true],

            // General Settings
            'timezone' => ['value' => 'UTC', 'type' => 'timezone', 'group' => 'general', 'is_public' => false],
            'date_format' => ['value' => 'Y-m-d', 'type' => 'text', 'group' => 'general', 'is_public' => true],
            'time_format' => ['value' => 'H:i:s', 'type' => 'text', 'group' => 'general', 'is_public' => true],
            'posts_per_page' => ['value' => 10, 'type' => 'integer', 'group' => 'general', 'is_public' => true],
            'enable_comments' => ['value' => true, 'type' => 'boolean', 'group' => 'general', 'is_public' => true],
            'enable_registration' => ['value' => true, 'type' => 'boolean', 'group' => 'general', 'is_public' => false],
            'maintenance_mode' => ['value' => false, 'type' => 'boolean', 'group' => 'general', 'is_public' => false],

            // Newsletter Popup Settings
            'popup_enabled' => ['value' => true, 'type' => 'boolean', 'group' => 'newsletter', 'is_public' => true],
            'popup_delay' => ['value' => 3000, 'type' => 'integer', 'group' => 'newsletter', 'is_public' => true],
            'popup_frequency' => ['value' => 24, 'type' => 'integer', 'group' => 'newsletter', 'is_public' => true],
            'popup_title' => ['value' => 'Stay Updated!', 'type' => 'text', 'group' => 'newsletter', 'is_public' => true],
            'popup_description' => ['value' => 'Subscribe to our newsletter to receive the latest updates and news.', 'type' => 'textarea', 'group' => 'newsletter', 'is_public' => true],
            'popup_button_text' => ['value' => 'Subscribe', 'type' => 'text', 'group' => 'newsletter', 'is_public' => true],
            'popup_close_text' => ['value' => 'No Thanks', 'type' => 'text', 'group' => 'newsletter', 'is_public' => true],

            // Enhanced Contact Information
            'office_hours' => ['value' => 'Monday–Friday, 9 AM–6 PM', 'type' => 'text', 'group' => 'contact', 'is_public' => true],
            'show_contact_in_header' => ['value' => true, 'type' => 'boolean', 'group' => 'contact', 'is_public' => true],
            'show_social_in_header' => ['value' => true, 'type' => 'boolean', 'group' => 'social', 'is_public' => true],

            // Legal & Policies Content
            'privacy_content' => ['value' => '<h3>Privacy Policy</h3><p>This is placeholder content for your Privacy Policy. Update this text in Admin Settings under Legal to reflect your actual policy.</p>', 'type' => 'textarea', 'group' => 'legal', 'is_public' => true],
            'terms_content' => ['value' => '<h3>Terms and Conditions</h3><p>This is placeholder content for your Terms and Conditions. Update this text in Admin Settings under Legal to reflect your actual terms.</p>', 'type' => 'textarea', 'group' => 'legal', 'is_public' => true],
            'cookies_content' => ['value' => '<h3>Cookie Policy</h3><p>This is placeholder content for your Cookie Policy. Update this text in Admin Settings under Legal to reflect your actual cookie usage.</p>', 'type' => 'textarea', 'group' => 'legal', 'is_public' => true],

            // About Page - Company Info
            'about_full_name' => ['value' => 'Geetee Management Services LLC', 'type' => 'text', 'group' => 'about', 'is_public' => true],
            'about_location' => ['value' => 'Windsor Mill, MD', 'type' => 'text', 'group' => 'about', 'is_public' => true],
            'about_founded' => ['value' => '2022', 'type' => 'text', 'group' => 'about', 'is_public' => true],
            'about_tagline' => ['value' => 'Always Going the Extra Mile: Building Lasting Customer Relationships', 'type' => 'text', 'group' => 'about', 'is_public' => true],
            'about_description_content' => ['value' => 'Located in the heart of Windsor Mill, Maryland, we are dedicated to providing comprehensive, reliable, and personalized services to individuals, families, and businesses. With a commitment to excellence and customer satisfaction, our team of experienced professionals ensures that every client receives tailored support to navigate complex financial, legal, and administrative processes.', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],
            'about_mission_content' => ['value' => 'Geetee Management Services LLC was founded in 2022 with a mission to empower families and individuals through expert guidance in tax and everyday administrative needs. As a non-profit organization dedicated to human services, we combine professional expertise with a passion for community support.', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],
            'about_vision_content' => ['value' => 'We believe in transparency, integrity, and innovation. From helping families secure financial protection to assisting with everyday administrative needs, we handle each case with the utmost care.', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],
            'about_cell' => ['value' => '857-472-4847', 'type' => 'text', 'group' => 'about', 'is_public' => true],
            'about_hours' => ['value' => 'Monday–Friday, 9 AM–6 PM', 'type' => 'text', 'group' => 'about', 'is_public' => true],
            'about_type' => ['value' => 'Non-profit organization dedicated to human services', 'type' => 'text', 'group' => 'about', 'is_public' => true],
            'about_community_focus_content' => ['value' => 'Proudly serving the Windsor Mill community and beyond since 2022', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],

            // About Page - Structured Sections (JSON stored in textarea)
            'about_features_json' => ['value' => '[
                {"title":"Accredited by the industry","description":"Industry accreditation is a mark of credibility, professionalism, and excellence. It signifies that a business, organization meets the highest standards.","icon":"accredited"},
                {"title":"Truthfulness & strong ethics","description":"In today\'s competitive business world, trust is a key factor when choosing an agency to work with. A trusted agency builds lasting relationships.","icon":"ethics"},
                {"title":"Reducing expenses","description":"Cost-saving is crucial of financial management for businesses and individuals. Whether you are running a startup or managing personal finances.","icon":"expenses"}
            ]', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],

            'about_statistics_json' => ['value' => '[
                {"number":"15","label":"Awards for excellent consulting service","suffix":""},
                {"number":"136","label":"Satisfied clients served","suffix":"+"}
            ]', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],

            'about_services_json' => ['value' => '[
                {"title":"Tax Preparation and Filing","description":"We specialize in professional income tax preparation and online tax filing for individuals, families, and small businesses. Our experts ensure you get your maximum tax refund guaranteed by identifying all eligible deductions, credits, and incentives.","icon":"financial","details":["Federal and state tax returns","E-filing for faster refunds","Audit support and representation","Tax planning consultations","Complex situations handling"]},
                {"title":"Financial Protection Strategies with Life Insurance","description":"Protect your family\'s future with our tailored life insurance solutions. We work with top providers to offer strategies that provide financial security in times of need.","icon":"protection","details":["Term life, whole life, and universal life insurance","Needs assessment for coverage amounts","Policy comparisons from multiple carriers","Estate planning integration","Ongoing policy reviews"]},
                {"title":"Tag and Title Services","description":"Skip the long lines at the Maryland Motor Vehicle Administration (MVA). We offer fast, convenient, and affordable tag and title services right here in Maryland, open five days a week.","icon":"vehicle","details":["Vehicle registration renewals","Title transfers for sales, gifts, or inheritance","Duplicate titles and tags","Handicap placards and specialty plates","MDOT-compliant services for commercial vehicles"]},
                {"title":"FBI Fingerprinting and Notary Services","description":"Available Monday through Friday from 9 a.m. to 6 p.m., our FBI fingerprinting and notary services are secure and professional.","icon":"notary","details":["Electronic fingerprinting for background checks","Submissions to FBI and state agencies","Document notarization services","Mobile notary options available","Walk-ins welcome during business hours"]},
                {"title":"Professional Photography","description":"Capture your special moments with our in-house professional photographer specializing in event and commercial photography.","icon":"photography","details":["Event coverage: Weddings, birthdays, corporate events","Commercial shoots: Product photography, headshots, real estate","Photo editing and digital delivery","Custom packages tailored to your budget"]},
                {"title":"Copy, Print, and Scan Services","description":"Convenient on-site black and white printing, copying, and scanning for all your document needs.","icon":"printing","details":["High-volume copying and printing","Scanning to digital formats (PDF, JPEG)","Binding and laminating options","Self-service or assisted use"]}
            ]', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],

            'about_values_json' => ['value' => '[
                {"title":"Integrity","description":"Honest and ethical practices in every interaction."},
                {"title":"Excellence","description":"Striving for the highest standards in service delivery."},
                {"title":"Empathy","description":"Understanding and addressing your unique needs."},
                {"title":"Innovation","description":"Utilizing the latest tools and methods for better results."}
            ]', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],

            'about_why_choose_us_json' => ['value' => '[
                {"title":"Expertise and Reliability","description":"Our certified professionals bring years of experience in tax preparation, financial consulting, and related fields."},
                {"title":"Convenience","description":"One-stop shop for a wide range of services, saving you time and effort."},
                {"title":"Affordability","description":"Competitive pricing with no hidden fees, ensuring value for every service."},
                {"title":"Customer-Centric Approach","description":"We prioritize building long-term relationships through personalized service and going the extra mile."},
                {"title":"Community Focus","description":"Proudly serving the Windsor Mill community and beyond since 2022."}
            ]', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],

            'about_testimonials_json' => ['value' => '[
                {"content":"My family finally got our work permit approved and delivered through Geetee after so much frustration with another firm.","author":"A.O.","role":"Client"},
                {"content":"They have a superb turnaround time in preparation of documents.","author":"A.J.","role":"Client"}
            ]', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],

            'about_certifications_json' => ['value' => '[
                "Tax Preparation (Comptroller Certification)",
                "Notary Public",
                "FBI Fingerprinting Services"
            ]', 'type' => 'textarea', 'group' => 'about', 'is_public' => true],
        ];

        foreach ($defaults as $key => $data) {
            // Only create if doesn't exist
            if (!Setting::where('key', $key)->exists()) {
                Setting::create([
                    'key' => $key,
                    'value' => $data['value'],
                    'type' => $data['type'],
                    'group' => $data['group'],
                    'is_public' => $data['is_public'],
                    'description' => $this->getSettingDescription($key)
                ]);
            }
        }
    }

    /**
     * Get setting description
     */
    private function getSettingDescription($key)
    {
        $descriptions = [
            'site_name' => 'The name of your website',
            'site_description' => 'A brief description of your website',
            'site_logo' => 'URL or path to your site logo',
            'site_favicon' => 'URL or path to your site favicon',
            'contact_email' => 'Primary contact email address',
            'contact_phone' => 'Primary contact phone number',
            'site_address' => 'Physical address of your organization',
            'seo_title' => 'Default SEO title for your site',
            'seo_description' => 'Default SEO description for your site',
            'seo_keywords' => 'Default SEO keywords for your site',
            'google_analytics_id' => 'Google Analytics tracking ID',
            'google_tag_manager_id' => 'Google Tag Manager container ID',
            'facebook_url' => 'Facebook page URL',
            'twitter_url' => 'Twitter profile URL',
            'instagram_url' => 'Instagram profile URL',
            'linkedin_url' => 'LinkedIn profile URL',
            'youtube_url' => 'YouTube channel URL',
            'primary_color' => 'Primary theme color',
            'secondary_color' => 'Secondary theme color',
            'font_family' => 'Default font family for the site',
            'enable_dark_mode' => 'Enable dark mode theme option',
            'timezone' => 'Default timezone for the application',
            'date_format' => 'Default date format',
            'time_format' => 'Default time format',
            'posts_per_page' => 'Number of posts to display per page',
            'enable_comments' => 'Allow comments on posts',
            'enable_registration' => 'Allow new user registration',
            'maintenance_mode' => 'Put site in maintenance mode',
            'popup_enabled' => 'Enable newsletter subscription popup',
            'popup_delay' => 'Delay in milliseconds before showing popup',
            'popup_title' => 'Title text for newsletter popup',
            'popup_description' => 'Description text for newsletter popup',
            'popup_button_text' => 'Subscribe button text',
            'popup_close_text' => 'Close button text',
            'office_hours' => 'Office hours information',
            'show_contact_in_header' => 'Show contact info in header',
            'show_social_in_header' => 'Show social media links in header',
            'privacy_content' => 'Rich text content for Privacy Policy page',
            'terms_content' => 'Rich text content for Terms and Conditions page',
            'cookies_content' => 'Rich text content for Cookie Policy page',

            // About Page
            'about_full_name' => 'Full legal name of the organization',
            'about_location' => 'City/State or location summary',
            'about_founded' => 'Year the organization was founded',
            'about_tagline' => 'Short tagline displayed in About page',
            'about_description_content' => 'Rich text About description shown on About page',
            'about_mission_content' => 'Rich text mission statement for About page',
            'about_vision_content' => 'Rich text vision statement for About page',
            'about_cell' => 'Secondary contact phone number',
            'about_hours' => 'Office hours for display on About page',
            'about_type' => 'Organization type summary',
            'about_community_focus_content' => 'Rich text community focus statement',
            'about_features_json' => 'JSON array of features (title, description, icon)',
            'about_statistics_json' => 'JSON array of statistics (number, label, suffix)',
            'about_services_json' => 'JSON array of services with details for About page',
            'about_values_json' => 'JSON array of company values (title, description)',
            'about_why_choose_us_json' => 'JSON array of reasons to choose us',
            'about_testimonials_json' => 'JSON array of testimonials (content, author, role)',
            'about_certifications_json' => 'JSON array of certifications strings',
        ];

        return $descriptions[$key] ?? '';
    }

    /**
     * Clear all settings cache
     */
    public function clearCache()
    {
        Setting::clearCache();
    }
}
