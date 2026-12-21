<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Site Settings
            [
                'key' => 'site_name',
                'value' => 'Geetee Management Services',
                'type' => 'text',
                'group' => 'site',
                'description' => 'Website name',
                'is_public' => true
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Tax & Immigration Consulting Firm',
                'type' => 'text',
                'group' => 'site',
                'description' => 'Website tagline',
                'is_public' => true
            ],
            [
                'key' => 'site_description',
                'value' => 'Geetee Management Services - Always Going the Extra Mile: Building Lasting Customer Relationships. Your trusted partner in tax, immigration, and essential administrative solutions.',
                'type' => 'textarea',
                'group' => 'site',
                'description' => 'Website description',
                'is_public' => true
            ],
            [
                'key' => 'site_logo',
                'value' => null,
                'type' => 'file',
                'group' => 'site',
                'description' => 'Website logo',
                'is_public' => true
            ],
            [
                'key' => 'site_favicon',
                'value' => null,
                'type' => 'file',
                'group' => 'site',
                'description' => 'Website favicon',
                'is_public' => true
            ],
            [
                'key' => 'site_timezone',
                'value' => 'UTC',
                'type' => 'text',
                'group' => 'site',
                'description' => 'Website timezone',
                'is_public' => false
            ],
            [
                'key' => 'site_maintenance_mode',
                'value' => false,
                'type' => 'boolean',
                'group' => 'site',
                'description' => 'Enable maintenance mode',
                'is_public' => true
            ],

            // SEO Settings
            [
                'key' => 'seo_keywords',
                'value' => 'tax preparation, immigration consulting, notary services, FBI fingerprinting, life insurance, tag and title services, Windsor Mill Maryland, Geetee Management Services',
                'type' => 'textarea',
                'group' => 'seo',
                'description' => 'SEO keywords',
                'is_public' => true
            ],
            [
                'key' => 'seo_google_analytics',
                'value' => null,
                'type' => 'text',
                'group' => 'seo',
                'description' => 'Google Analytics tracking ID',
                'is_public' => true
            ],
            [
                'key' => 'seo_google_tag_manager',
                'value' => null,
                'type' => 'text',
                'group' => 'seo',
                'description' => 'Google Tag Manager ID',
                'is_public' => true
            ],
            [
                'key' => 'seo_facebook_pixel',
                'value' => null,
                'type' => 'text',
                'group' => 'seo',
                'description' => 'Facebook Pixel ID',
                'is_public' => true
            ],

            // Social Media Settings
            [
                'key' => 'facebook_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'Facebook page URL',
                'is_public' => true
            ],
            [
                'key' => 'twitter_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'Twitter profile URL',
                'is_public' => true
            ],
            [
                'key' => 'instagram_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'Instagram profile URL',
                'is_public' => true
            ],
            [
                'key' => 'linkedin_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'LinkedIn profile URL',
                'is_public' => true
            ],
            [
                'key' => 'youtube_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'YouTube channel URL',
                'is_public' => true
            ],

            // Email Settings
            [
                'key' => 'email_from_name',
                'value' => 'Geetee Management Services',
                'type' => 'text',
                'group' => 'email',
                'description' => 'Email from name',
                'is_public' => false
            ],
            [
                'key' => 'email_from_address',
                'value' => 'geeteemanagement@gmail.com',
                'type' => 'email',
                'group' => 'email',
                'description' => 'Email from address',
                'is_public' => false
            ],
            [
                'key' => 'email_smtp_host',
                'value' => null,
                'type' => 'text',
                'group' => 'email',
                'description' => 'SMTP host',
                'is_public' => false
            ],
            [
                'key' => 'email_smtp_port',
                'value' => 587,
                'type' => 'integer',
                'group' => 'email',
                'description' => 'SMTP port',
                'is_public' => false
            ],
            [
                'key' => 'email_smtp_username',
                'value' => null,
                'type' => 'text',
                'group' => 'email',
                'description' => 'SMTP username',
                'is_public' => false
            ],
            [
                'key' => 'email_smtp_password',
                'value' => null,
                'type' => 'password',
                'group' => 'email',
                'description' => 'SMTP password',
                'is_public' => false
            ],
            [
                'key' => 'email_smtp_encryption',
                'value' => 'tls',
                'type' => 'text',
                'group' => 'email',
                'description' => 'SMTP encryption (tls/ssl)',
                'is_public' => false
            ],

            // Payment Settings
            [
                'key' => 'payment_bank_name',
                'value' => 'CKLS Foundation Bank',
                'type' => 'text',
                'group' => 'payment',
                'description' => 'Bank name for payments',
                'is_public' => true
            ],
            [
                'key' => 'payment_account_name',
                'value' => 'Center for Knowledge and Leadership Studies',
                'type' => 'text',
                'group' => 'payment',
                'description' => 'Account holder name',
                'is_public' => true
            ],
            [
                'key' => 'payment_account_number',
                'value' => '1234567890',
                'type' => 'text',
                'group' => 'payment',
                'description' => 'Bank account number',
                'is_public' => true
            ],
            [
                'key' => 'payment_sort_code',
                'value' => '12-34-56',
                'type' => 'text',
                'group' => 'payment',
                'description' => 'Bank sort code',
                'is_public' => true
            ],
            [
                'key' => 'payment_swift_code',
                'value' => 'CKLSGB2L',
                'type' => 'text',
                'group' => 'payment',
                'description' => 'SWIFT/BIC code',
                'is_public' => true
            ],
            [
                'key' => 'payment_bank_address',
                'value' => '123 Banking Street, London, UK',
                'type' => 'textarea',
                'group' => 'payment',
                'description' => 'Bank address',
                'is_public' => true
            ],
            [
                'key' => 'payment_instructions',
                'value' => 'Please use your registration reference as the payment reference to ensure proper allocation of your payment.',
                'type' => 'textarea',
                'group' => 'payment',
                'description' => 'Payment instructions for users',
                'is_public' => true
            ],

            // Theme Settings
            [
                'key' => 'theme_primary_color',
                'value' => '#02134F',
                'type' => 'color',
                'group' => 'theme',
                'description' => 'Primary theme color',
                'is_public' => true
            ],
            [
                'key' => 'theme_secondary_color',
                'value' => '#6c757d',
                'type' => 'color',
                'group' => 'theme',
                'description' => 'Secondary theme color',
                'is_public' => true
            ],
            [
                'key' => 'theme_accent_color',
                'value' => '#28a745',
                'type' => 'color',
                'group' => 'theme',
                'description' => 'Accent theme color',
                'is_public' => true
            ],
            [
                'key' => 'theme_text_color',
                'value' => '#333333',
                'type' => 'color',
                'group' => 'theme',
                'description' => 'Text color',
                'is_public' => true
            ],
            [
                'key' => 'theme_background_color',
                'value' => '#ffffff',
                'type' => 'color',
                'group' => 'theme',
                'description' => 'Background color',
                'is_public' => true
            ],
            [
                'key' => 'theme_font_family',
                'value' => 'Arial, sans-serif',
                'type' => 'text',
                'group' => 'theme',
                'description' => 'Font family',
                'is_public' => true
            ],

            // Contact Settings
            [
                'key' => 'contact_phone',
                'value' => '410-929-9388',
                'type' => 'text',
                'group' => 'contact',
                'description' => 'Primary contact phone number',
                'is_public' => true
            ],
            [
                'key' => 'contact_email',
                'value' => 'geeteemanagement@gmail.com',
                'type' => 'email',
                'group' => 'contact',
                'description' => 'Primary contact email address',
                'is_public' => true
            ],
            [
                'key' => 'contact_address',
                'value' => '8310 Liberty Road, Windsor Mill, MD 21244',
                'type' => 'textarea',
                'group' => 'contact',
                'description' => 'Physical address',
                'is_public' => true
            ],
            [
                'key' => 'contact_hours',
                'value' => 'Monday–Friday, 9 AM–6 PM',
                'type' => 'textarea',
                'group' => 'contact',
                'description' => 'Business hours',
                'is_public' => true
            ],
            [
                'key' => 'contact_fax',
                'value' => null,
                'type' => 'text',
                'group' => 'contact',
                'description' => 'Fax number',
                'is_public' => true
            ],
            
            // Legal & Policies Content
            [
                'key' => 'privacy_content',
                'value' => '<h3>Privacy Policy</h3><p>This is placeholder content for your Privacy Policy. Update this text in Admin Settings under Legal to reflect your actual policy.</p>',
                'type' => 'textarea',
                'group' => 'legal',
                'description' => 'Rich text content for Privacy Policy page',
                'is_public' => true
            ],
            [
                'key' => 'terms_content',
                'value' => '<h3>Terms and Conditions</h3><p>This is placeholder content for your Terms and Conditions. Update this text in Admin Settings under Legal to reflect your actual terms.</p>',
                'type' => 'textarea',
                'group' => 'legal',
                'description' => 'Rich text content for Terms and Conditions page',
                'is_public' => true
            ],
            [
                'key' => 'cookies_content',
                'value' => '<h3>Cookie Policy</h3><p>This is placeholder content for your Cookie Policy. Update this text in Admin Settings under Legal to reflect your actual cookie usage.</p>',
                'type' => 'textarea',
                'group' => 'legal',
                'description' => 'Rich text content for Cookie Policy page',
                'is_public' => true
            ],
            [
                'key' => 'contact_whatsapp',
                'value' => null,
                'type' => 'text',
                'group' => 'contact',
                'description' => 'WhatsApp number',
                'is_public' => true
            ],

            // Additional Social Media
            [
                'key' => 'tiktok_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'TikTok profile URL',
                'is_public' => true
            ],
            [
                'key' => 'pinterest_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'Pinterest profile URL',
                'is_public' => true
            ],
            [
                'key' => 'telegram_url',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'description' => 'Telegram channel URL',
                'is_public' => true
            ],

            // Newsletter Settings
            [
                'key' => 'newsletter_enabled',
                'value' => true,
                'type' => 'boolean',
                'group' => 'newsletter',
                'description' => 'Enable newsletter subscription',
                'is_public' => true
            ],
            [
                'key' => 'newsletter_welcome_subject',
                'value' => 'Welcome to CKLS Newsletter',
                'type' => 'text',
                'group' => 'newsletter',
                'description' => 'Welcome email subject',
                'is_public' => false
            ],
            [
                'key' => 'newsletter_welcome_message',
                'value' => 'Thank you for subscribing to our newsletter. Stay updated with the latest news and events.',
                'type' => 'textarea',
                'group' => 'newsletter',
                'description' => 'Welcome email message',
                'is_public' => false
            ],

            // General Settings
            [
                'key' => 'copyright_text',
                'value' => '© 2025 Geetee Management Services LLC. All rights reserved.',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Copyright text displayed in footer',
                'is_public' => true,
            ],
            [
                'key' => 'show_contact_in_header',
                'value' => true,
                'type' => 'boolean',
                'group' => 'general',
                'description' => 'Show contact information in header',
                'is_public' => true,
            ],
            [
                'key' => 'show_social_in_header',
                'value' => true,
                'type' => 'boolean',
                'group' => 'general',
                'description' => 'Show social media links in header',
                'is_public' => true,
            ],
            [
                'key' => 'office_hours',
                'value' => 'Monday–Friday, 9 AM–6 PM',
                'type' => 'text',
                'group' => 'contact',
                'description' => 'Office hours displayed in header',
                'is_public' => true,
            ],
            [
                'key' => 'general_privacy_policy_url',
                'value' => '/privacy-policy',
                'type' => 'url',
                'group' => 'general',
                'description' => 'Privacy policy page URL',
                'is_public' => true
            ],
            [
                'key' => 'general_terms_url',
                'value' => '/terms-of-service',
                'type' => 'url',
                'group' => 'general',
                'description' => 'Terms of service page URL',
                'is_public' => true
            ],
            [
                'key' => 'general_registration_enabled',
                'value' => true,
                'type' => 'boolean',
                'group' => 'general',
                'description' => 'Allow user registration',
                'is_public' => true
            ],
            [
                'key' => 'general_max_upload_size',
                'value' => '10',
                'type' => 'integer',
                'group' => 'general',
                'description' => 'Maximum file upload size (MB)',
                'is_public' => false
            ],
            [
                'key' => 'general_allowed_file_types',
                'value' => 'jpg,jpeg,png,gif,pdf,doc,docx',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Allowed file upload types',
                'is_public' => false
            ]
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
