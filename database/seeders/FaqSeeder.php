<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            // Tax Services FAQs
            [
                'question' => 'What documents do I need to bring for tax preparation?',
                'answer' => 'Please bring your W-2s, 1099s, receipts for deductions, previous year\'s tax return, Social Security cards for all family members, and any other relevant tax documents. We\'ll provide you with a complete checklist when you schedule your appointment.',
                'category' => 'Tax Services',
                'status' => true,
                'featured' => true,
                'sort_order' => 1
            ],
            [
                'question' => 'How much does tax preparation cost?',
                'answer' => 'Our tax preparation fees are competitive and transparent with no hidden costs. Pricing varies based on the complexity of your return. We offer free consultations to discuss your needs and provide an accurate quote.',
                'category' => 'Tax Services',
                'status' => true,
                'featured' => true,
                'sort_order' => 2
            ],
            [
                'question' => 'Do you guarantee maximum refunds?',
                'answer' => 'Yes! We guarantee you\'ll get your maximum tax refund. Our certified tax preparers identify all eligible deductions and credits to ensure you receive every dollar you\'re entitled to.',
                'category' => 'Tax Services',
                'status' => true,
                'featured' => true,
                'sort_order' => 3
            ],
            [
                'question' => 'Can you help with back taxes or IRS issues?',
                'answer' => 'Absolutely. We provide audit support and representation, help with back tax filings, and offer tax planning consultations to minimize future liabilities. Our team can guide you through complex IRS situations.',
                'category' => 'Tax Services',
                'status' => true,
                'featured' => false,
                'sort_order' => 4
            ],
            [
                'question' => 'How quickly can I get my refund?',
                'answer' => 'With our e-filing service, most refunds are processed within 21 days by the IRS. We use secure, IRS-approved software to ensure fast and accurate processing of your return.',
                'category' => 'Tax Services',
                'status' => true,
                'featured' => false,
                'sort_order' => 5
            ],

            // Immigration Services FAQs
            [
                'question' => 'What immigration services do you provide?',
                'answer' => 'We provide non-attorney assistance with immigration document preparation including forms for visas, work permits, green cards, and citizenship applications. We help organize documents, review forms, and guide you through the process.',
                'category' => 'Immigration Services',
                'status' => true,
                'featured' => true,
                'sort_order' => 6
            ],
            [
                'question' => 'Are you licensed attorneys?',
                'answer' => 'No, we are not licensed attorneys. We provide document preparation services and guidance on immigration forms. For complex legal cases requiring legal advice, we recommend consulting with a licensed immigration attorney.',
                'category' => 'Immigration Services',
                'status' => true,
                'featured' => true,
                'sort_order' => 7
            ],
            [
                'question' => 'How long does the immigration process take?',
                'answer' => 'Processing times vary depending on the type of application and current USCIS workload. We help ensure your documents are properly prepared and submitted to avoid delays. Our clients have praised our quick turnaround times and successful approvals.',
                'category' => 'Immigration Services',
                'status' => true,
                'featured' => false,
                'sort_order' => 8
            ],
            [
                'question' => 'Do you help with document translation?',
                'answer' => 'Yes, we provide guidance on required evidence and translations for your immigration applications. We can help you understand what documents need to be translated and connect you with certified translation services.',
                'category' => 'Immigration Services',
                'status' => true,
                'featured' => false,
                'sort_order' => 9
            ],

            // Tag and Title Services FAQs
            [
                'question' => 'What tag and title services do you offer?',
                'answer' => 'We offer vehicle registration renewals, title transfers for sales/gifts/inheritance, duplicate titles and tags, handicap placards, specialty plates, and MDOT-compliant services for commercial vehicles. Skip the long MVA lines!',
                'category' => 'Tag and Title',
                'status' => true,
                'featured' => true,
                'sort_order' => 10
            ],
            [
                'question' => 'Can I get same-day service for tag and title?',
                'answer' => 'Yes! With our efficient process, you can often handle everything in one visit, often same-day. We\'re open five days a week and much faster than waiting in MVA lines.',
                'category' => 'Tag and Title',
                'status' => true,
                'featured' => false,
                'sort_order' => 11
            ],
            [
                'question' => 'What documents do I need for title transfer?',
                'answer' => 'You\'ll need the current title, bill of sale, valid ID, and insurance information. For gifts or inheritance, additional documentation may be required. We\'ll guide you through the specific requirements for your situation.',
                'category' => 'Tag and Title',
                'status' => true,
                'featured' => false,
                'sort_order' => 12
            ],

            // Notary and Fingerprinting FAQs
            [
                'question' => 'What are your hours for notary and fingerprinting services?',
                'answer' => 'Our notary and FBI fingerprinting services are available Monday through Friday from 9 AM to 6 PM. Walk-ins are welcome during business hours, and we offer mobile notary services upon request.',
                'category' => 'Notary Services',
                'status' => true,
                'featured' => true,
                'sort_order' => 13
            ],
            [
                'question' => 'What do I need to bring for FBI fingerprinting?',
                'answer' => 'Bring a valid government-issued photo ID and any paperwork from your employer or agency requesting the background check. We use electronic fingerprinting for accurate submissions to FBI and state agencies.',
                'category' => 'Notary Services',
                'status' => true,
                'featured' => false,
                'sort_order' => 14
            ],
            [
                'question' => 'Do you offer mobile notary services?',
                'answer' => 'Yes, we offer mobile notary services upon request. This is convenient for document signing at your location. Contact us to schedule and discuss availability and fees for mobile services.',
                'category' => 'Notary Services',
                'status' => true,
                'featured' => false,
                'sort_order' => 15
            ],

            // Life Insurance FAQs
            [
                'question' => 'What types of life insurance do you offer?',
                'answer' => 'We offer term life, whole life, and universal life insurance options. We work with top providers to find the best coverage for your family\'s needs and budget, including integration with estate planning and retirement strategies.',
                'category' => 'Life Insurance',
                'status' => true,
                'featured' => true,
                'sort_order' => 16
            ],
            [
                'question' => 'How do you determine how much coverage I need?',
                'answer' => 'We conduct a comprehensive needs assessment considering your income, debts, family size, future expenses, and financial goals. We\'ll help you determine the right coverage amount to protect your family\'s financial future.',
                'category' => 'Life Insurance',
                'status' => true,
                'featured' => false,
                'sort_order' => 17
            ],

            // General Business FAQs
            [
                'question' => 'What makes Geetee Management Services different?',
                'answer' => 'We\'re your one-stop shop for tax, immigration, and administrative services. Our certified professionals provide personalized service, competitive pricing with no hidden fees, and we truly go the extra mile to build lasting customer relationships.',
                'category' => 'General',
                'status' => true,
                'featured' => true,
                'sort_order' => 18
            ],
            [
                'question' => 'Do you offer payment plans or financing?',
                'answer' => 'We offer competitive pricing and work with clients to find payment solutions that fit their budget. Contact us to discuss payment options for your specific services.',
                'category' => 'General',
                'status' => true,
                'featured' => false,
                'sort_order' => 19
            ],
            [
                'question' => 'How do I schedule an appointment?',
                'answer' => 'You can call us at 410-929-9388, email geeteemanagement@gmail.com, or visit our office at 8310 Liberty Road, Windsor Mill, MD 21244. We\'re open Monday-Friday, 9 AM-6 PM.',
                'category' => 'General',
                'status' => true,
                'featured' => true,
                'sort_order' => 20
            ],
            [
                'question' => 'Do you serve clients outside of Windsor Mill?',
                'answer' => 'Yes! While we\'re proudly based in Windsor Mill, Maryland, we serve clients throughout the greater Baltimore area and beyond. Many of our services can be handled remotely or with minimal in-person visits.',
                'category' => 'General',
                'status' => true,
                'featured' => false,
                'sort_order' => 21
            ]
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}