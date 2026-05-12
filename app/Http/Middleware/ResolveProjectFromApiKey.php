<?php

namespace App\Http\Middleware;

use App\Models\Project;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveProjectFromApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');
        if (! $apiKey) {
            return response()->json([
                'message' => 'Missing X-API-KEY header.',
            ], 401);
        }

        $project = Project::query()
            ->where('api_key', $apiKey)
            ->where('is_active', true)
            ->first();

        if (! $project) {
            return response()->json([
                'message' => 'Invalid API key.',
            ], 401);
        }

        $request->attributes->set('project', $project);
        $request->attributes->set('project_id', $project->id);
        app()->instance('currentProject', $project);

        return $next($request);
    }
}

