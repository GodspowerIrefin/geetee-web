<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companyName = $this->faker->company();
        $name = $this->faker->optional(0.7)->name() ?? $companyName;
        $industries = ['Technology', 'Healthcare', 'Finance', 'Education', 'Retail', 'Manufacturing', 'Real Estate', 'Consulting', 'Media', 'Non-profit'];
        $statuses = ['active', 'inactive', 'pending'];
        
        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'company_name' => $companyName,
            'industry' => $this->faker->randomElement($industries),
            'description' => $this->faker->optional(0.8)->paragraphs(2, true),
            'logo' => $this->faker->optional(0.6)->imageUrl(200, 200, 'business'),
            'website' => $this->faker->optional(0.8)->url(),
            'email' => $this->faker->optional(0.9)->companyEmail(),
            'phone' => $this->faker->optional(0.7)->phoneNumber(),
            'address' => $this->faker->optional(0.6)->address(),
            'contact_person' => $this->faker->optional(0.8)->name(),
            'contact_position' => $this->faker->optional(0.7)->jobTitle(),
            'contact_email' => $this->faker->optional(0.8)->safeEmail(),
            'contact_phone' => $this->faker->optional(0.6)->phoneNumber(),
            'social_links' => $this->faker->optional(0.5)->randomElements([
                'linkedin' => 'https://linkedin.com/company/' . \Illuminate\Support\Str::slug($companyName),
                'twitter' => 'https://twitter.com/' . \Illuminate\Support\Str::slug($companyName),
                'facebook' => 'https://facebook.com/' . \Illuminate\Support\Str::slug($companyName),
                'instagram' => 'https://instagram.com/' . \Illuminate\Support\Str::slug($companyName)
            ], $this->faker->numberBetween(1, 3)),
            'status' => $this->faker->randomElement($statuses),
            'is_featured' => $this->faker->boolean(25),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'partnership_start_date' => $this->faker->optional(0.8)->dateTimeBetween('-3 years', '-1 month'),
            'partnership_end_date' => $this->faker->optional(0.3)->dateTimeBetween('-1 month', '+2 years'),
            'testimonial' => $this->faker->optional(0.4)->paragraphs(2, true),
            'testimonial_rating' => $this->faker->optional(0.4)->numberBetween(3, 5),
            'meta' => $this->faker->optional(0.2)->randomElements([
                'project_count' => $this->faker->numberBetween(1, 20),
                'total_revenue' => $this->faker->randomFloat(2, 10000, 500000),
                'satisfaction_score' => $this->faker->randomFloat(1, 4.0, 5.0)
            ]),
        ];
    }
}
