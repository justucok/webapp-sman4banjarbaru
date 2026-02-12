<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => \App\Models\Company::factory(),
            'title' => $this->faker->jobTitle(),
            'location' => $this->faker->city(),
            'salary_min' => $this->faker->optional()->numberBetween(3000000, 10000000),
            'salary_max' => $this->faker->optional()->numberBetween(10000001, 20000000),
            'description' => $this->faker->paragraphs(3, true),
            'job_type' => $this->faker->randomElement(['full_time', 'part_time', 'internship']),
            'is_active' => $this->faker->boolean(90), // 90% chance true
            'published_at' => $this->faker->optional()->dateTimeBetween('-2 months', 'now'),
            'deadline' => $this->faker->dateTimeBetween('now', '+3 months'),
        ];
    }
}
