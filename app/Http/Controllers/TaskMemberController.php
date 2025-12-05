<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionID;
use App\Http\Resources\Auth\UserResource;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class TaskMemberController extends Controller
{
    public function __construct()
    {
        $this->middleware(SetPermissionID::class);
    }

    public function index(Request $request)
    {
        Gate::authorize('MemberList', Task::class);
        $project_id = $request->header('X-Project-ID');
        $task_id = $request->header('X-Task-ID');
        $task = Project::findOrFail($project_id)->tasks()->findOrFail($task_id);
        $members = $task->users;
        return UserResource::collection($members);
    }

    public function show(Request $request, User $member)
    {
        $project_id = $request->header('X-Project-ID');
        $task_id = $request->header('X-Task-ID');
        $project = Project::findOrFail($project_id);
        $task = $project->tasks()->findOrFail($task_id);
        Gate::authorize('MemberShow', [$task, $project, $member]);
        return UserResource::make($member);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['user_id' => 'required|integer|exists:users,id']);
        $member = $validated['user_id'];
        $project_id = $request->header('X-Project-ID');
        $task_id = $request->header('X-Task-ID');
        $project = Project::findOrFail($project_id);
        $task = $project->tasks()->findOrFail($task_id);
        $member = User::findOrFail($member);
        Gate::authorize('assign', [$task, $project, $member]);
        $task->users()->attach($member);
        return UserResource::make($member)->additional(["message" => "Member assigned successfully"]);
    }

    public function destroy(Request $request, User $member)
    {
        $project_id = $request->header('X-Project-ID');
        $task_id = $request->header('X-Task-ID');
        $project = Project::findOrFail($project_id);
        $task = $project->tasks()->findOrFail($task_id);
        Gate::authorize('unassign', [$task, $project, $member]);
        $task->users()->detach($member);
        return UserResource::make($member)->additional(["message" => "Member unassigned successfully"]);
    }
}
