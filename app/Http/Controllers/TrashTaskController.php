<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionID;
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
        $this->middleware(SetPermissionID::class);
    }

    public function index()
    {
        Gate::authorize('trashAccess', Task::class);
        $project_id = request()->header('X-Project-ID');
        $tasks = Project::findOrFail($project_id)->tasks()->onlyTrashed()->get();
        return TaskResource::collection($tasks)->additional(["message" => "trashed tasks"]);
    }

    public function show(int $task_id)
    {
        Gate::authorize('trashAccess', Task::class);
        $project_id = request()->header('X-Project-ID');
        $task = Project::findOrFail($project_id)->tasks()->onlyTrashed()->findOrFail($task_id);
        return TaskResource::make($task)->additional(["message" => "trashed task"]);
    }

    public function restore(int $task_id)
    {
        Gate::authorize('trashAccess', Task::class);
        $project_id = request()->header('X-Project-ID');
        $project = Project::findOrFail($project_id);
        $task = $project->tasks()->onlyTrashed()->findOrFail($task_id);
        $task->restore();
        return TaskResource::make($task)->additional(["message" => "task restored"]);
    }

    public function forceDelete(int $task_id)
    {
        Gate::authorize('trashAccess', Task::class);
        $project_id = request()->header('X-Project-ID');
        $project = Project::findOrFail($project_id);
        $task = $project->tasks()->onlyTrashed()->findOrFail($task_id);
        $task->forceDelete();
        return TaskResource::make($task)->additional(["message" => "task force deleted"]);
    }
}
