<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some specific programs with predefined data
        $specificPrograms = [
            [
                'title' => 'Leadership Development Program',
                'description' => 'A comprehensive 12-week program designed to develop strong, ethical leaders who can make a positive impact in their communities and organizations. This program combines biblical principles with modern leadership methodologies.',
                'short_description' => 'Develop strong, ethical leadership skills through biblical principles and modern methodologies.',
                'price' => 299.00,
                'duration' => '12 weeks',
                'max_participants' => 25,
                'schedule' => [
                    'days' => ['Tuesday', 'Thursday'],
                    'time' => '19:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'intermediate',
                'requirements' => 'Basic understanding of leadership concepts and commitment to attend all sessions.',
                'objectives' => 'Participants will learn to lead with integrity, develop emotional intelligence, build effective teams, and create positive organizational culture.',
                'instructor' => 'Dr. John Smith',
                'location' => 'CKLS Main Campus',
                'is_online' => false,
                'is_active' => true,
                'status' => 'upcoming',
                'start_date' => now()->addWeeks(2),
                'end_date' => now()->addWeeks(14),
                'meta_title' => 'Leadership Development Program - CKLS',
                'meta_description' => 'Join our comprehensive leadership development program and learn to lead with integrity and purpose.',
                'sort_order' => 1
            ],
            [
                'title' => 'Family Life and Relationship Building',
                'description' => 'This program focuses on strengthening family bonds and building healthy relationships. Participants will learn communication skills, conflict resolution, and biblical principles for family life.',
                'short_description' => 'Strengthen family bonds and build healthy relationships through biblical principles.',
                'price' => 199.00,
                'duration' => '8 weeks',
                'max_participants' => 30,
                'schedule' => [
                    'days' => ['Saturday'],
                    'time' => '10:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'beginner',
                'requirements' => 'Open to all individuals and families seeking to improve their relationships.',
                'objectives' => 'Learn effective communication, conflict resolution, and biblical principles for strong family relationships.',
                'instructor' => 'Pastor Mary Johnson',
                'location' => null,
                'is_online' => true,
                'is_active' => true,
                'status' => 'upcoming',
                'start_date' => now()->addWeeks(3),
                'end_date' => now()->addWeeks(11),
                'meta_title' => 'Family Life and Relationship Building - CKLS',
                'meta_description' => 'Strengthen your family relationships through our comprehensive family life program.',
                'sort_order' => 2
            ],
            [
                'title' => 'Character Development Workshop',
                'description' => 'A intensive workshop series focused on developing strong moral character and ethical decision-making skills. Based on biblical values and practical application.',
                'short_description' => 'Develop strong moral character and ethical decision-making skills.',
                'price' => null, // Free program
                'duration' => '4 weeks',
                'max_participants' => 50,
                'schedule' => [
                    'days' => ['Wednesday'],
                    'time' => '18:30',
                    'timezone' => 'UTC'
                ],
                'level' => 'beginner',
                'requirements' => 'No prerequisites required. Open to all ages 16 and above.',
                'objectives' => 'Understand the importance of character, develop personal values, and learn to make ethical decisions in daily life.',
                'instructor' => 'Rev. David Wilson',
                'location' => 'Community Center',
                'is_online' => false,
                'is_active' => true,
                'status' => 'ongoing',
                'start_date' => now()->subWeeks(1),
                'end_date' => now()->addWeeks(3),
                'meta_title' => 'Character Development Workshop - CKLS',
                'meta_description' => 'Join our free character development workshop and build strong moral foundations.',
                'sort_order' => 3
            ],
            [
                'title' => 'Youth Leadership Academy',
                'description' => 'Designed specifically for young people aged 16-25, this program develops the next generation of leaders through mentorship, practical training, and character development.',
                'short_description' => 'Develop the next generation of leaders through mentorship and practical training.',
                'price' => 150.00,
                'duration' => '10 weeks',
                'max_participants' => 20,
                'schedule' => [
                    'days' => ['Friday'],
                    'time' => '17:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'beginner',
                'requirements' => 'Ages 16-25, commitment to attend all sessions and participate in community service project.',
                'objectives' => 'Develop leadership skills, build confidence, learn teamwork, and complete a community service project.',
                'instructor' => 'Coach Sarah Brown',
                'location' => null,
                'is_online' => true,
                'is_active' => true,
                'status' => 'upcoming',
                'start_date' => now()->addMonth(),
                'end_date' => now()->addMonths(3),
                'meta_title' => 'Youth Leadership Academy - CKLS',
                'meta_description' => 'Empower young leaders through our comprehensive youth leadership academy.',
                'sort_order' => 4
            ],
            [
                'title' => 'Relationship Education Program',
                'description' => 'A comprehensive program focused on building healthy relationships, communication skills, and understanding biblical principles for marriage and dating. Perfect for singles, couples, and those preparing for marriage.',
                'short_description' => 'Build healthy relationships through biblical principles and effective communication.',
                'price' => 249.00,
                'duration' => '10 weeks',
                'max_participants' => 35,
                'schedule' => [
                    'days' => ['Sunday'],
                    'time' => '14:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'beginner',
                'requirements' => 'Open to singles and couples of all ages seeking to improve their relationships.',
                'objectives' => 'Learn healthy communication, conflict resolution, biblical foundations for relationships, and preparation for marriage.',
                'instructor' => 'Dr. Lisa Thompson',
                'location' => 'CKLS Main Campus',
                'is_online' => false,
                'is_active' => true,
                'status' => 'upcoming',
                'start_date' => now()->addWeeks(4),
                'end_date' => now()->addWeeks(14),
                'meta_title' => 'Relationship Education Program - CKLS',
                'meta_description' => 'Learn to build healthy, lasting relationships through our comprehensive relationship education program.',
                'sort_order' => 5
            ],
            [
                'title' => 'Manhood & Fatherhood Excellence',
                'description' => 'A transformative program designed specifically for men to develop biblical manhood, responsible fatherhood, and strong family leadership. Covers topics like integrity, provision, protection, and spiritual leadership.',
                'short_description' => 'Develop biblical manhood and responsible fatherhood through spiritual leadership training.',
                'price' => 199.00,
                'duration' => '8 weeks',
                'max_participants' => 25,
                'schedule' => [
                    'days' => ['Saturday'],
                    'time' => '08:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'intermediate',
                'requirements' => 'Open to men 18 and above, fathers and future fathers encouraged to attend.',
                'objectives' => 'Understand biblical manhood, develop fatherhood skills, learn family leadership, and build accountability relationships.',
                'instructor' => 'Pastor Robert Anderson',
                'location' => 'Men\'s Ministry Center',
                'is_online' => false,
                'is_active' => true,
                'status' => 'ongoing',
                'start_date' => now()->subWeeks(2),
                'end_date' => now()->addWeeks(6),
                'meta_title' => 'Manhood & Fatherhood Excellence - CKLS',
                'meta_description' => 'Transform into the man and father God called you to be through our manhood and fatherhood program.',
                'sort_order' => 6
            ],
            [
                'title' => 'Values Education & Ethics',
                'description' => 'A foundational program that explores core Christian values, ethical decision-making, and moral development. Designed to help participants develop a strong value system based on biblical principles.',
                'short_description' => 'Develop a strong value system and ethical decision-making based on biblical principles.',
                'price' => null, // Free program
                'duration' => '6 weeks',
                'max_participants' => 60,
                'schedule' => [
                    'days' => ['Thursday'],
                    'time' => '19:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'beginner',
                'requirements' => 'No prerequisites. Open to all ages 14 and above.',
                'objectives' => 'Understand core Christian values, develop ethical reasoning skills, and apply biblical principles to daily decisions.',
                'instructor' => 'Dr. Grace Williams',
                'location' => null,
                'is_online' => true,
                'is_active' => true,
                'status' => 'upcoming',
                'start_date' => now()->addWeeks(6),
                'end_date' => now()->addWeeks(12),
                'meta_title' => 'Values Education & Ethics - CKLS',
                'meta_description' => 'Build a strong moral foundation through our free values education and ethics program.',
                'sort_order' => 7
            ],
            [
                'title' => 'Mentorship Training Program',
                'description' => 'Equip yourself to become an effective mentor and guide others in their personal and spiritual growth. Learn mentoring techniques, relationship building, and how to create lasting impact in others\' lives.',
                'short_description' => 'Learn to become an effective mentor and guide others in their personal growth.',
                'price' => 179.00,
                'duration' => '7 weeks',
                'max_participants' => 30,
                'schedule' => [
                    'days' => ['Tuesday'],
                    'time' => '18:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'intermediate',
                'requirements' => 'Previous leadership experience preferred. Commitment to mentor at least one person after completion.',
                'objectives' => 'Learn mentoring principles, develop listening skills, understand different mentoring styles, and create effective mentoring relationships.',
                'instructor' => 'Coach Jennifer Martinez',
                'location' => 'CKLS Training Center',
                'is_online' => false,
                'is_active' => true,
                'status' => 'upcoming',
                'start_date' => now()->addWeeks(8),
                'end_date' => now()->addWeeks(15),
                'meta_title' => 'Mentorship Training Program - CKLS',
                'meta_description' => 'Learn to become an effective mentor and make lasting impact in others\' lives.',
                'sort_order' => 8
            ],
            [
                'title' => 'Workshops & Seminars Series',
                'description' => 'A dynamic series of workshops and seminars covering various topics including personal development, spiritual growth, practical life skills, and community engagement. New topics each month.',
                'short_description' => 'Dynamic workshops covering personal development, spiritual growth, and practical life skills.',
                'price' => 49.00,
                'duration' => 'Ongoing',
                'max_participants' => 100,
                'schedule' => [
                    'days' => ['Saturday'],
                    'time' => '10:00',
                    'timezone' => 'UTC'
                ],
                'level' => 'beginner',
                'requirements' => 'No prerequisites. Drop-in sessions welcome.',
                'objectives' => 'Gain practical skills, spiritual insights, and personal development tools through interactive workshops.',
                'instructor' => 'Various Expert Speakers',
                'location' => 'CKLS Conference Hall',
                'is_online' => false,
                'is_active' => true,
                'status' => 'ongoing',
                'start_date' => now()->subMonths(2),
                'end_date' => now()->addMonths(10),
                'meta_title' => 'Workshops & Seminars Series - CKLS',
                'meta_description' => 'Join our ongoing workshops and seminars for personal development and spiritual growth.',
                'sort_order' => 9
            ],
            [
                'title' => 'Community Outreach Training',
                'description' => 'Learn effective strategies for community engagement and outreach. This program equips participants with skills to make a positive impact in their local communities.',
                'short_description' => 'Learn effective strategies for community engagement and outreach.',
                'price' => 99.00,
                'duration' => '6 weeks',
                'max_participants' => 40,
                'schedule' => [
                    'days' => ['Monday'],
                    'time' => '19:30',
                    'timezone' => 'UTC'
                ],
                'level' => 'intermediate',
                'requirements' => 'Previous volunteer experience preferred but not required.',
                'objectives' => 'Learn community assessment, project planning, volunteer management, and sustainable outreach strategies.',
                'instructor' => 'Dr. Michael Davis',
                'location' => 'CKLS Training Center',
                'is_online' => false,
                'is_active' => true,
                'status' => 'completed',
                'start_date' => now()->subMonths(3),
                'end_date' => now()->subMonths(1),
                'meta_title' => 'Community Outreach Training - CKLS',
                'meta_description' => 'Learn to make a positive impact in your community through our outreach training program.',
                'sort_order' => 10
            ]
        ];

        // Create the specific programs
        foreach ($specificPrograms as $programData) {
            Program::create($programData);
        }

        // Create additional random programs
        Program::factory(15)->create();
        
        // Create some programs with specific states
        Program::factory(5)->upcoming()->active()->create();
        Program::factory(3)->ongoing()->active()->create();
        Program::factory(4)->completed()->create();
        Program::factory(2)->online()->free()->create();
        Program::factory(3)->offline()->withEvent()->create();
        Program::factory(2)->inactive()->create();
    }
}