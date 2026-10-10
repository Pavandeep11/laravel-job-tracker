<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\JobPosting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobPosting>
 */
class JobPostingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraph(),
            'location' => 'Remote',
            'employment_type' => 'Full-time',
            'salary_min' => 70000,
            'salary_max' => 100000,
            'source_url' => fake()->url(),
            'status' => 'open',
        ];
    }
}