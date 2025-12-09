<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionIdHeader;
use App\Http\Requests\Task\TaskRequest;
use App\Http\Resources\Task\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware(SetPermissionIdHeader::class);
    }
    public function index(Request $request)
    {
        Gate::authorize('index', Task::class);
        $project_id = (int) getPermissionsTeamId();
        $project = Project::findOrFail($project_id);
        $tasks = $project->tasks->sortBy('completed');
        return TaskResource::collection($tasks);
    }
   public function store(TaskRequest $request)
    {
        Gate::authorize('create', Task::class);
        $project_id = (int) getPermissionsTeamId();
        $validated = array_merge(['project_id' => $project_id], $request->validated());
        $task = Task::create($validated);
        return TaskResource::make($task)->additional(["message" => "Task created successfully."]);
    }
    public function show(Task $task)
    {
        Gate::authorize('show', $task);
        return TaskResource::make($task);
    }
    public function update(TaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);
        $project_id = (int) getPermissionsTeamId();
        $validated = array_merge(['project_id' => $project_id], $request->validated());
        $task->update($validated);
        return TaskResource::make($task)->additional(["message" => "Task updated successfully."]);
    }
    public function destroy(Task $task)
    {
        Gate::authorize('destroy', $task);
        $task->delete();
        return TaskResource::make($task)->additional(["message" => "Task deleted successfully."]);
    }

    public function doneTask(Task $task)
    {
        Gate::authorize('done', $task);
        $task->completed = true;
        $task->save();
        return TaskResource::make($task)->additional(["message" => "Task done successfully."]);
    }
    public function undoneTask(Task $task)
    {
        Gate::authorize('done', $task);
        $task->completed = false;
        $task->save();
        return TaskResource::make($task)->additional(["message" => "Task undone successfully."]);
    }
}
