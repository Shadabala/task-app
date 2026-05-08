<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserOwnsProject
{
    public function handle(Request $request, Closure $next): Response
    {
        $project = $request->route('project');

        if (! $project) {
            abort(404, 'Project not found.');
        }

        if ((int) $project->owner_id !== (int) auth()->id()) {
            abort(403, 'You do not own this project.');
        }

        return $next($request);
    }
}