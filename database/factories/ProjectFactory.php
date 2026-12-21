<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);
        $projectTypes = ['web_development', 'mobile_app', 'desktop_app', 'api_development', 'consulting', 'maintenance'];
        $statuses = ['planning', 'in_progress', 'completed', 'on_hold', 'cancelled'];
        $technologies = ['PHP', 'Laravel', 'JavaScript', 'React', 'Vue.js', 'Node.js', 'Python', 'MySQL', 'PostgreSQL', 'MongoDB'];
        
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'description' => $this->faker->paragraphs(3, true),
            'short_description' => $this->faker->optional(0.8)->sentence(10),
            'client_name' => $this->faker->company(),
            'project_type' => $this->faker->randomElement($projectTypes),
            'status' => $this->faker->randomElement($statuses),
            'start_date' => $this->faker->dateTimeBetween('-2 years', '-6 months'),
            'end_date' => $this->faker->optional(0.7)->dateTimeBetween('-6 months', 'now'),
            'budget' => $this->faker->optional(0.8)->randomFloat(2, 5000, 100000),
            'image' => $this->faker->optional(0.6)->imageUrl(800, 600, 'business'),
            'gallery' => $this->faker->optional(0.4)->randomElements([
                $this->faker->imageUrl(800, 600, 'business'),
                $this->faker->imageUrl(800, 600, 'technics'),
                $this->faker->imageUrl(800, 600, 'abstract')
            ], $this->faker->numberBetween(1, 3)),
            'technologies' => $this->faker->randomElements($technologies, $this->faker->numberBetween(2, 5)),
            'project_url' => $this->faker->optional(0.7)->url(),
            'github_url' => $this->faker->optional(0.5)->url(),
            'is_featured' => $this->faker->boolean(20),
            'is_published' => $this->faker->boolean(80),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'meta' => $this->faker->optional(0.3)->randomElements([
                'seo_title' => $this->faker->sentence(6),
                'seo_description' => $this->faker->sentence(12),
                'keywords' => $this->faker->words(5)
            ]),
        ];
    }
}
