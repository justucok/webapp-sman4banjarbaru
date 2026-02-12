<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\University>
 */
class UniversityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' University',
            'slug' => $this->faker->unique()->slug(),
            'logo' => $this->faker->optional()->imageUrl(200, 200, 'education', true, 'University Logo'),
            'website' => $this->faker->optional()->url(),
            'description' => $this->faker->paragraph(),
        ];
    }
}
