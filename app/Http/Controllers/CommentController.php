<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Task;

class CommentController extends Controller
{
    public function index(Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $comments = $task->comments()->with('user')->get();

        return response()->json(CommentResource::collection($comments));
    }

    public function store(StoreCommentRequest $request, Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $comment = $task->comments()->create([
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        $comment->load('user');

        return response()->json(new CommentResource($comment), 201);
    }

    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $comment->update($request->validated());

        return response()->json(new CommentResource($comment));
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted']);
    }
}
