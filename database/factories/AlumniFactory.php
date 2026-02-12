<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alumni>
 */
class AlumniFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nisn' => $this->faker->unique()->numerify('##########'), // 10 digit number
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'birth' => $this->faker->date(),
            'address' => $this->faker->address(),
            'graduation_year' => $this->faker->year(),
            'major' => $this->faker->randomElement(['IPA', 'IPS', 'BAHASA']),
            'phone' => $this->faker->optional()->phoneNumber(),

            // 'status' => $this->faker->optional()->randomElement(['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja']),
            // 'company_name' => $this->faker->optional()->company(),
            // 'job_position' => $this->faker->optional()->jobTitle(),
            // 'university_name' => $this->faker->optional()->company().' University',
            // 'is_registered' => $this->faker->boolean(),

        ];
    }
}
