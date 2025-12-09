<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    // Task Policies
    public function index(User $user): bool
    {
        return $user->hasPermissionTo('viewAny task');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create task');
    }

    public function show(User $user, Task $task): bool
    {
        return $user->hasPermissionTo('view task') and
            $task->project->id == getPermissionsTeamId();
    }

    public function update(User $user, Task $task): bool
    {
        return $user->hasPermissionTo('update task') and
            $task->project->id == getPermissionsTeamId();
    }

    public function destroy(User $user, Task $task): bool
    {
        return $user->hasPermissionTo('delete task') and
            $task->project->id == getPermissionsTeamId();
    }

    public function done(user $user, Task $task): bool
    {
        return $user->hasPermissionTo('done task') and
            $task->project->id == getPermissionsTeamId() and
            ($user->hasRole('admin') or
                $task->assignees()->where('user_id', $user->id)->exists());
    }



    // Task Members Policies
    public function MemberList(User $user, Task $task): bool
    {
        return $user->hasPermissionTo('viewAny assignees') and
            $task->project->id == getPermissionsTeamId();
    }

    public function MemberShow(User $user, Task $task, User $assigned): bool
    {
        return $user->hasPermissionTo('view assignees') and
            $task->project->id == getPermissionsTeamId() and
            $assigned->hasAnyRole(['admin', 'member']) and
            $task->assignees()->where('user_id', $assigned->id)->exists();
    }

    public function assign(User $user, Task $task, User $member): bool
    {
        return $user->hasPermissionTo('assign member') and
            $task->project->id == getPermissionsTeamId() and
            $member->hasAnyRole(['admin', 'member']) and
            !($task->assignees()->where('user_id', $member->id)->exists());
    }

    public function unassign(User $user, Task $task, User $assigned): bool
    {
        return $user->hasPermissionTo('unassign member') and
            $task->project->id == getPermissionsTeamId() and
            $task->assignees()->where('user_id', $assigned->id)->exists();
    }

    public function trashAccess(User $user): bool
    {
        return $user->hasPermissionTo('Trash Task');
    }
}
