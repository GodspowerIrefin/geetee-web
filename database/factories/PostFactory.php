<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;
use App\Models\User;
use App\Models\Admin;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categoryId = fake()->numberBetween(1, 6);
        $titleAndContent = $this->generateContextualContent($categoryId);
        
        return [
            'title' => $titleAndContent['title'],
            'slug' => fake()->unique()->slug(),
            'excerpt' => $titleAndContent['excerpt'],
            'content' => $titleAndContent['content'],
            'featured_image' => fake()->imageUrl(1200, 800, 'leadership'),
            'gallery' => json_encode([]), // Empty gallery by default
            'category_id' => $categoryId,
            'admin_id' => Admin::inRandomOrder()->first()?->id ?? 1, // Use existing admin ID
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'featured' => fake()->boolean(15), // 15% chance of being featured
            'comments_enabled' => fake()->boolean(90), // 90% chance comments enabled
            'meta_title' => $titleAndContent['title'],
            'meta_description' => $titleAndContent['excerpt'],
            'meta_keywords' => $titleAndContent['keywords'],
            'views' => fake()->numberBetween(0, 10000),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-2 years', 'now'),
            'created_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'updated_at' => now(),
        ];
    }
    
    /**
     * Generate contextual content based on category
     */
    private function generateContextualContent($categoryId): array
    {
        $contentTemplates = [
            1 => [ // Leadership Development
                'titles' => [
                    'Building Authentic Leadership in the 21st Century',
                    'The Power of Servant Leadership in Organizations',
                    'Developing Emotional Intelligence as a Leader',
                    'Leading with Integrity: A Kingdom Perspective',
                    'Transformational Leadership: Inspiring Change',
                    'The Leader as a Mentor: Developing Others',
                    'Overcoming Leadership Challenges with Grace',
                    'Vision-Driven Leadership: Seeing Beyond Today'
                ],
                'keywords' => 'leadership,development,integrity,vision,transformation,servant leadership'
            ],
            2 => [ // Marriage & Family
                'titles' => [
                    'Building Strong Marriages: Foundation Principles',
                    'Effective Communication in Marriage',
                    'Raising Children with Kingdom Values',
                    'The Art of Conflict Resolution in Families',
                    'Creating a Legacy Through Strong Families',
                    'Balancing Work and Family Life',
                    'Teaching Character to the Next Generation',
                    'The Role of Faith in Family Relationships'
                ],
                'keywords' => 'marriage,family,relationships,parenting,communication,values'
            ],
            3 => [ // Character Building
                'titles' => [
                    'Developing Unshakeable Character',
                    'The Power of Integrity in Daily Life',
                    'Building Moral Courage in Difficult Times',
                    'Character Formation: A Lifelong Journey',
                    'The Role of Discipline in Character Development',
                    'Honesty and Transparency: Living Authentically',
                    'Overcoming Character Flaws with Grace',
                    'The Character of a Kingdom Citizen'
                ],
                'keywords' => 'character,integrity,moral courage,discipline,authenticity,values'
            ],
            4 => [ // Community Impact
                'titles' => [
                    'Making a Difference in Your Community',
                    'Social Responsibility and Kingdom Living',
                    'Building Bridges Across Cultural Divides',
                    'Volunteer Leadership: Serving Others',
                    'Creating Positive Change Through Service',
                    'Community Development: A Kingdom Approach',
                    'Addressing Social Issues with Compassion',
                    'The Power of Collective Action'
                ],
                'keywords' => 'community,service,social responsibility,volunteer,change,impact'
            ],
            5 => [ // Faith & Values
                'titles' => [
                    'Living by Kingdom Principles',
                    'Faith in Action: Practical Christianity',
                    'The Integration of Faith and Work',
                    'Biblical Worldview in Modern Society',
                    'Spiritual Growth and Personal Development',
                    'The Power of Prayer in Leadership',
                    'Walking in Purpose and Calling',
                    'Faith-Based Decision Making'
                ],
                'keywords' => 'faith,kingdom principles,spiritual growth,prayer,purpose,calling'
            ],
            6 => [ // Youth Development
                'titles' => [
                    'Developing Young Leaders for Tomorrow',
                    'Mentoring the Next Generation',
                    'Youth Leadership Programs That Work',
                    'Building Confidence in Young People',
                    'Teaching Life Skills to Youth',
                    'The Power of Youth in Community Change',
                    'Preparing Youth for Leadership Roles',
                    'Character Development in Young Leaders'
                ],
                'keywords' => 'youth,mentoring,leadership development,life skills,character,next generation'
            ]
        ];
        
        $template = $contentTemplates[$categoryId] ?? $contentTemplates[1];
        $title = fake()->randomElement($template['titles']);
        
        $excerpt = "This article explores key insights and practical strategies for " . strtolower($title) . ". Drawing from biblical principles and modern leadership theory, we examine how to implement these concepts in daily life.";
        
        $content = "<p>" . $excerpt . "</p>\n\n";
        $content .= "<h2>Introduction</h2>\n<p>" . fake()->paragraph(3) . "</p>\n\n";
        $content .= "<h2>Key Principles</h2>\n<p>" . fake()->paragraph(4) . "</p>\n\n";
        $content .= "<h2>Practical Application</h2>\n<p>" . fake()->paragraph(3) . "</p>\n\n";
        $content .= "<h2>Biblical Foundation</h2>\n<p>" . fake()->paragraph(2) . "</p>\n\n";
        $content .= "<h2>Conclusion</h2>\n<p>" . fake()->paragraph(2) . "</p>";
        
        return [
            'title' => $title,
            'excerpt' => $excerpt,
            'content' => $content,
            'keywords' => $template['keywords']
        ];
    }

    /**
     * Indicate that the blog post is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    /**
     * Indicate that the blog post is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }

    /**
     * Indicate that the blog post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    /**
     * Create a blog post with high engagement.
     */
    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'views' => fake()->numberBetween(5000, 50000),
            'featured' => true,
        ]);
    }
}