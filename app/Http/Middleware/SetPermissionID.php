<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPermissionID
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $project_id = $request->header('X-Project-Id') ?? null;
        if(!$project_id)
        {
            $project_id = $request->route('project')->id ?? null;
            if (!$project_id)
            {
                return response()->json(["message" => "No project id found"], Response::HTTP_NOT_FOUND);
            }
        }
        setPermissionsTeamId($project_id);
        $user->unsetRelation('roles')->unsetRelation('permissions');
        return $next($request);
    }
}
