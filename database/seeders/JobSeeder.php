<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Job;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // For each company, make 2 jobs
        $companies = Company::all();

        foreach ($companies as $company) {
            Job::factory()->count(2)->create([
                'company_id' => $company->id,
            ]);
        }
    }
}
