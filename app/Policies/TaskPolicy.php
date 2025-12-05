<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    // Task Policies
    public function index(User $user)
    {
        return $user->hasPermissionTo('viewAny task');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('create task');
    }

    public function show(User $user, Task $task)
    {
        return $user->hasPermissionTo('view task') and
            $task->project->id == getPermissionsTeamId();
    }

    public function update(User $user, Task $task)
    {
        return $user->hasPermissionTo('update task') and
            $task->project->id == getPermissionsTeamId();
    }

    public function destroy(User $user, Task $task)
    {
        return $user->hasPermissionTo('delete task') and
            $task->project->id == getPermissionsTeamId();
    }

    public function done(user $user, Task $task)
    {
        return $user->hasPermissionTo('done task') and
            $task->project->id == getPermissionsTeamId();
    }



    // Task Members Policies
    public function MemberList(User $user)
    {
        return $user->hasPermissionTo('viewAny member');
    }

    public function MemberShow(User $user, Task $task, Project $project, User $member)
    {
        return $user->hasPermissionTo('view member') and
            $project->members()->where('user_id', $member->id) and
            $task->users()->where('user_id', $member->id)->exists();
    }

    public function assign(User $user, Task $task, Project $project, User $member)
    {
        return $user->hasPermissionTo('assign member') and
            $project->members()->where('user_id', $member->id)->exists() and
            !($task->users()->where('user_id', $member->id)->exists());
    }

    public function unassign(User $user, Task $task, Project $project, User $member)
    {
        return $user->hasPermissionTo('unassign member') and
            $project->members()->where('user_id', $member->id)->exists() and
            $task->users()->where('user_id', $member->id)->exists();
    }

    public function trashAccess(User $user)
    {
        return $user->hasPermissionTo('Trash Task');
    }
}
