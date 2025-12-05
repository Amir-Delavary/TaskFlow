<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function haveAccess(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function show(User $user, Comment $comment, Task $task): bool
    {
        return $user->hasAnyRole(['admin', 'member']) and
            $task->comments()->where('id', $comment->id)->exists();
    }

    public function changeComment(User $user, Comment $comment): bool
    {
        return $user->comments()->where('id', $comment->id)->exists();
    }
}
