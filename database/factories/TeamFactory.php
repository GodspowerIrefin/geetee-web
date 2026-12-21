<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->name();
        $departments = ['Development', 'Design', 'Marketing', 'Sales', 'Management', 'HR', 'Finance', 'Operations'];
        $positions = ['Senior Developer', 'Junior Developer', 'UI/UX Designer', 'Project Manager', 'Marketing Specialist', 'Sales Executive', 'CEO', 'CTO', 'HR Manager'];
        $skills = ['PHP', 'Laravel', 'JavaScript', 'React', 'Vue.js', 'Node.js', 'Python', 'Design', 'Marketing', 'Management', 'Communication', 'Leadership'];
        
        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'position' => $this->faker->randomElement($positions),
            'department' => $this->faker->randomElement($departments),
            'bio' => $this->faker->paragraphs(3, true),
            'short_bio' => $this->faker->sentence(15),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->optional(0.7)->phoneNumber(),
            'photo' => $this->faker->optional(0.8)->imageUrl(400, 400, 'people'),
            'social_links' => $this->faker->optional(0.6)->randomElements([
                'linkedin' => 'https://linkedin.com/in/' . \Illuminate\Support\Str::slug($name),
                'twitter' => 'https://twitter.com/' . \Illuminate\Support\Str::slug($name),
                'github' => 'https://github.com/' . \Illuminate\Support\Str::slug($name),
                'website' => $this->faker->url()
            ], $this->faker->numberBetween(1, 3)),
            'skills' => $this->faker->randomElements($skills, $this->faker->numberBetween(3, 6)),
            'education' => $this->faker->optional(0.8)->sentence(8),
            'experience' => $this->faker->optional(0.9)->paragraphs(2, true),
            'joined_date' => $this->faker->dateTimeBetween('-5 years', '-1 month'),
            'is_featured' => $this->faker->boolean(30),
            'is_active' => $this->faker->boolean(90),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'meta' => $this->faker->optional(0.2)->randomElements([
                'awards' => $this->faker->words(3),
                'certifications' => $this->faker->words(2),
                'languages' => $this->faker->randomElements(['English', 'Spanish', 'French', 'German'], 2)
            ]),
        ];
    }
}
