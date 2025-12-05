<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionID;
use App\Http\Requests\Project\ProjectRequest;
use App\Http\Resources\Project\ProjectResource;
use App\Models\Project;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware(SetPermissionID::class)->except('index', 'store');
    }
    public function index()
    {
        $user = auth()->user();
        $projects = $user->projects;
        return ProjectResource::collection($projects);
    }

    public function show(Project $project)
    {
        $user = auth()->user();
        Gate::authorize('show', $project);
        return ProjectResource::make($project)->additional(["role" => $user->getRoleNames()[0]]);
    }

    public function store(ProjectRequest $request)
    {
        $user = auth()->user();
        $validated = $request->validated();
        $project = Project::create($validated);
        $user->projects()->attach($project->id);
        setPermissionsTeamId($project->id);
        $user->assignRole('admin');
        return ProjectResource::make($project)->additional(["message" => "Project created."]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        Gate::authorize('update', $project);
        $project->name = $request->name;
        $project->save();
        return ProjectResource::make($project)->additional(["message" => "This project updated."]);
    }

    public function destroy(Project $project)
    {
        Gate::authorize('destroy', $project);
        $project->delete();
        return ProjectResource::make($project)->additional(["message" => "This project deleted."]);
    }
}
