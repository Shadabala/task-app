<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Jobs\ProcessTaskReport;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Project::where('owner_id', auth()->id())
                ->withCount('tasks')
                ->latest()
                ->paginate(10)
        );
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = Project::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'owner_id' => auth()->id(),
        ]);

        return response()->json($project, 201);
    }

    public function show(Project $project): JsonResponse
    {
        if ((int) $project->owner_id !== (int) auth()->id()) {
            abort(403);
        }

        if (request()->boolean('report')) {
            ProcessTaskReport::dispatch($project);
        }

        return response()->json($project->load('tasks'));
    }

    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        if ((int) $project->owner_id !== (int) auth()->id()) {
            abort(403);
        }

        $project->update($request->validated());

        return response()->json($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        if ((int) $project->owner_id !== (int) auth()->id()) {
            abort(403);
        }

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully',
        ]);
    }
}