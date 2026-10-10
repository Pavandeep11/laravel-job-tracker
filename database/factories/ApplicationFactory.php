<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'job_posting_id' => JobPosting::factory(),
            'status' => fake()->randomElement([
                'wishlist',
                'applied',
                'interview',
                'offer',
                'rejected',
                'withdrawn',
            ]),
            'applied_at' => fake()->optional()->date(),
            'cover_letter' => fake()->optional()->paragraph(),
            'resume_version' => 'resume-v1',
        ];
    }
}