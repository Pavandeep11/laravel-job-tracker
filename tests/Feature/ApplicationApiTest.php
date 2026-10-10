<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_application(): void
    {
        $user = User::factory()->create();

        $jobPosting = JobPosting::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/applications', [
                'job_posting_id' => $jobPosting->id,
                'status' => 'applied',
                'applied_at' => '2026-09-20',
                'cover_letter' => 'I am excited to apply.',
                'resume_version' => 'resume-v1',
            ]);

        $response
            ->assertStatus(201)
            ->assertJsonPath('data.status', 'applied');

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'job_posting_id' => $jobPosting->id,
            'status' => 'applied',
        ]);
    }

    public function test_unauthenticated_user_cannot_create_application(): void
    {
        $jobPosting = JobPosting::factory()->create();

        $response = $this->postJson('/api/applications', [
            'job_posting_id' => $jobPosting->id,
            'status' => 'applied',
        ]);

        $response->assertStatus(401);
    }
    
    public function test_user_cannot_view_another_users_application(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $jobPosting = JobPosting::factory()->create();

        $application = Application::factory()->create([
            'user_id' => $userB->id,
            'job_posting_id' => $jobPosting->id,
        ]);

        $response = $this->actingAs($userA)
            ->getJson("/api/applications/{$application->id}");

        $response->assertStatus(403);
    }
    
    public function test_user_cannot_delete_another_users_application(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $jobPosting = JobPosting::factory()->create();

        $application = Application::factory()->create([
            'user_id' => $userB->id,
            'job_posting_id' => $jobPosting->id,
        ]);

        $response = $this->actingAs($userA)
            ->deleteJson("/api/applications/{$application->id}");

        $response->assertStatus(403);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
        ]);
    }
    
    public function test_user_cannot_update_another_users_application(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $jobPosting = JobPosting::factory()->create();

        $application = Application::factory()->create([
            'user_id' => $userB->id,
            'job_posting_id' => $jobPosting->id,
            'status' => 'applied',
        ]);

        $response = $this->actingAs($userA)
            ->patchJson("/api/applications/{$application->id}", [
                'status' => 'interview',
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'applied',
        ]);
    }
}