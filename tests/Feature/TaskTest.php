<?php

namespace Tests\Feature;

use App\Events\TaskStatusUpdated;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_creation_fails_with_invalid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/tasks', [
                'title' => '',
                'priority' => 'urgent',
                'project_id' => 999,
                'due_date' => now()->subDay()->toDateString(),
            ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'title',
            'priority',
            'project_id',
            'due_date',
        ]);
    }

    public function test_owner_can_create_task_for_own_project(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'owner_id' => $owner->id,
        ]);

        $response = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/tasks', [
                'title' => 'Create API',
                'description' => 'Build task API',
                'status' => 'pending',
                'priority' => 'high',
                'assigned_to_id' => $assignee->id,
                'project_id' => $project->id,
                'due_date' => now()->addDays(3)->toDateString(),
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Create API',
            'priority' => 'high',
            'assigned_to_id' => $assignee->id,
            'project_id' => $project->id,
        ]);
    }

    public function test_task_status_updated_event_is_dispatched_when_task_completed(): void
    {
        Event::fake();

        $owner = User::factory()->create();

        $project = Project::factory()->create([
            'owner_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to_id' => $owner->id,
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($owner, 'sanctum')
            ->putJson('/api/tasks/' . $task->id, [
                'title' => $task->title,
                'description' => $task->description,
                'status' => 'completed',
                'priority' => $task->priority,
                'assigned_to_id' => $task->assigned_to_id,
                'project_id' => $task->project_id,
                'due_date' => now()->addDays(2)->toDateString(),
            ]);

        $response->assertStatus(200);

        Event::assertDispatched(TaskStatusUpdated::class);
    }

    public function test_unassigned_non_owner_cannot_view_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = Project::factory()->create([
            'owner_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser, 'sanctum')
            ->getJson('/api/tasks/' . $task->id);

        $response->assertStatus(403);
    }
}