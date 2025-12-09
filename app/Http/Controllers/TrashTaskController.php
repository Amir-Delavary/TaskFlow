<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionIdParam;
use App\Http\Resources\Task\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class TrashTaskController extends Controller
{
    public function __construct()
    {
        $this->middleware(SetPermissionIdParam::class);
    }

    public function index(Project $project)
    {
        Gate::authorize('trashAccess', Task::class);
        $tasks = $project->tasks()->onlyTrashed()->get();
        return TaskResource::collection($tasks)->additional(["message" => "trashed tasks"]);
    }

    public function show(Project $project, int $task_id): TaskResource
    {
        Gate::authorize('trashAccess', Task::class);
        $task = $project->tasks()->onlyTrashed()->findOrFail($task_id);
        return TaskResource::make($task)->additional(["message" => "trashed task"]);
    }

    public function restore(Project $project, int $task_id): TaskResource
    {
        Gate::authorize('trashAccess', Task::class);
        $task = $project->tasks()->onlyTrashed()->findOrFail($task_id);
        $task->restore();
        return TaskResource::make($task)->additional(["message" => "task restored"]);
    }

    public function forceDelete(Project $project, int $task_id): TaskResource
    {
        Gate::authorize('trashAccess', Task::class);
        $task = $project->tasks()->onlyTrashed()->findOrFail($task_id);
        $task->forceDelete();
        return TaskResource::make($task)->additional(["message" => "task force deleted"]);
    }
}
