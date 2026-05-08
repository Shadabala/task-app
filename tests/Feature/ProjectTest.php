<?php

namespace Tests\Feature;

use App\Jobs\ProcessTaskReport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_project(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/projects', [
                'title' => 'CRM System',
                'description' => 'Client management project',
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('projects', [
            'title' => 'CRM System',
            'description' => 'Client management project',
            'owner_id' => $user->id,
        ]);
    }

    public function test_non_owner_cannot_delete_project(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = Project::factory()->create([
            'owner_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser, 'sanctum')
            ->deleteJson('/api/projects/' . $project->id);

        $response->assertStatus(403);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
        ]);
    }

    public function test_project_report_job_is_queued_when_report_query_is_present(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $project = Project::factory()->create([
            'owner_id' => $user->id,
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/projects/' . $project->id . '?report=1');

        $response->assertStatus(200);

        Queue::assertPushed(ProcessTaskReport::class);
    }
}