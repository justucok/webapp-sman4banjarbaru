<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScholarshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $universities = \App\Models\University::all();

    foreach ($universities as $university) {
        \App\Models\Scholarship::factory()->create([
            'university_id' => $university->id,
        ]);
    }
    }
}
