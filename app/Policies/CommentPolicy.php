<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;

class CommentPolicy
{
    public function haveAccess(User $user, Task $task): bool
    {
        return $user->hasAnyRole(['admin', 'member']) and
            $task->project->id == getPermissionsTeamId();
    }

    public function show(User $user, Comment $comment, Task $task): bool
    {
        return $user->hasAnyRole(['admin', 'member']) and
            $task->project->id == getPermissionsTeamId() and
            $comment->task_id === $task->id;
    }

    public function changeComment(User $user, Comment $comment, Task $task): bool
    {
        return $user->hasAnyRole(['admin', 'member']) and
            $task->project->id == getPermissionsTeamId() and
            $comment->task_id === $task->id and
            $comment->user_id === $user->id;
    }
}
