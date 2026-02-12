<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Scholarship>
 */
class ScholarshipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'university_id' => \App\Models\University::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(3, true),
            'level' => $this->faker->randomElement(['s1', 's2', 's3', 'd3']),
            'deadline' => $this->faker->dateTimeBetween('now', '+6 months'),
            'application_website' => $this->faker->optional()->url(),
            'is_active' => $this->faker->boolean(90), // 90% chance true
            'published_at' => $this->faker->optional()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
