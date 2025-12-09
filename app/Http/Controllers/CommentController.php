<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPermissionIdHeader;
use App\Http\Requests\Comment\CommentRequest;
use App\Http\Resources\Comment\CommentResource;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(SetPermissionIdHeader::class);
    }

    public function index(Task $task)
    {
        Gate::authorize('haveAccess', [Comment::class, $task]);
        $comments = $task->comments()->whereNull('parent_id')
            ->with('replies', 'replies.replies')->get();
        return CommentResource::collection($comments);
    }

    public function store(CommentRequest $request, Task $task)
    {
        Gate::authorize('haveAccess', [Comment::class, $task]);
        $user = auth()->user();
        $validated = array_merge(['user_id' => $user->id, "task_id" => $task->id], $request->validated());
        $comment = Comment::create($validated);
        return CommentResource::make($comment)->additional(["message" => "Comment created successfully."]);
    }

    public function show(Task $task, Comment $comment)
    {
        Gate::authorize('show', [$comment, $task]);
        $comment->load('replies', 'replies.replies');
        return CommentResource::make($comment);
    }

    public function update(CommentRequest $request, Task $task, Comment $comment)
    {
        Gate::authorize('changeComment', [$comment, $task]);
        $user_id = $comment->user_id;
        $parent_id = $comment->parent_id;
        $task_id = $comment->task_id;
        $validated = array_merge(['user_id' => $user_id, "task_id" => $task_id],
            $request->validated());
        $validated['parent_id'] = $parent_id;
        $comment->update($validated);
        return CommentResource::make($comment)->additional(["message" => "Comment updated successfully."]);
    }

    public function destroy(Task $task, Comment $comment)
    {
        Gate::authorize('changeComment', [$comment, $task]);
        $comment->delete();
        return CommentResource::make($comment)->additional(["message" => "Comment deleted successfully."]);
    }
}
