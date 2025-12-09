<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionIdHeader;
use App\Http\Resources\Auth\UserResource;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class TaskAssigneesController extends Controller
{
    public function __construct()
    {
        $this->middleware(SetPermissionIdHeader::class);
    }

    public function index(Task $task)
    {
        Gate::authorize('MemberList', $task);
        $assignees = $task->assignees;
        return UserResource::collection($assignees);
    }

    public function show(Task $task, User $assigned): UserResource
    {
        Gate::authorize('MemberShow', [$task, $assigned]);
        return UserResource::make($assigned);
    }

    public function store(Request $request, Task $task): UserResource
    {
        $validated = $request->validate(['user_id' => 'required|integer|exists:users,id']);
        $member_id = $validated['user_id'];
        $member = User::findOrFail($member_id);
        Gate::authorize('assign', [$task, $member]);
        $task->assignees()->attach($member);
        return UserResource::make($member)->additional(["message" => "Member assigned successfully"]);
    }

    public function destroy(Task $task, User $assigned): UserResource
    {
        Gate::authorize('unassign', [$task, $assigned]);
        $task->assignees()->detach($assigned);
        return UserResource::make($assigned)->additional(["message" => "Member unassigned successfully"]);
    }
}
