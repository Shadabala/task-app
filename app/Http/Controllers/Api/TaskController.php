<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Events\TaskStatusUpdated;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class TaskController extends BaseController
{
    private function authorizeTask(Task $task): void
    {
        $task->loadMissing('project');

        if (
            (int) $task->assigned_to_id !== (int) auth()->id() &&
            (int) $task->project->owner_id !== (int) auth()->id()
        ) {
            abort(403);
        }
    }
    
    // private function authorizeTask(Task $task) : void
    // {
    //     $userId = auth()->id();

    //     if($task->assigned_to_id !== $userId && $task->project->owner_id !== $userId)
    //     {
    //         abort(403);
    //     }
    // }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $project = Project::findOrFail($request->project_id);

        if ((int) $project->owner_id !== (int) auth()->id()) {
            abort(403);
        }

        $task = Task::create($request->validated());

        return response()->json($task, 201);
    }

    // public function store(StoreTaskRequest $request)
    // {
    //     $project = Project::findOrFail($request->project_id);

    //     if($project->owner_id !== auth()->id())
    //     {
    //         abort(403);
    //     }

    //     $task = Task::create($request->validated());

    //     return response()->json($task, 201);
    // }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorizeTask($task);

        $oldStatus = $task->status;
        $task->update($request->validated());

        if($oldStatus !== 'completed' && $task->status === 'completed')
        {
            event(new TaskStatusUpdated($task));
        }

        return response()->json($task);
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);
        return $task->load(['project', 'assignee']);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Task Deleted'
        ]);
    }
}
