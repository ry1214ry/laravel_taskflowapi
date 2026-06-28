<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignUsersRequest;
use App\Http\Requests\MoveTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Column;
use App\Models\Task;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request, Column $column)
    {
        if ($column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $position = $request->position ?? $column->tasks()->max('position') + 1;

        $task = $column->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority ?? 'medium',
            'due_date' => $request->due_date,
            'position' => $position,
        ]);

        return response()->json(new TaskResource($task), 201);
    }

    public function show(Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->load('users', 'comments.user', 'attachments');

        return response()->json(new TaskResource($task));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->update($request->validated());

        return response()->json(new TaskResource($task));
    }

    public function destroy(Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted']);
    }

    public function move(MoveTaskRequest $request, Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->update([
            'column_id' => $request->column_id,
            'position' => $request->position ?? $task->position,
        ]);

        return response()->json(new TaskResource($task));
    }

    public function assign(AssignUsersRequest $request, Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->users()->sync($request->user_ids);

        $task->load('users');

        return response()->json(new TaskResource($task));
    }

    public function search()
    {
        $query = Task::whereHas('column.board', function ($q) {
            $q->where('user_id', auth()->id());
        });

        if ($title = request('title')) {
            $query->where('title', 'like', "%{$title}%");
        }

        if ($priority = request('priority')) {
            $query->where('priority', $priority);
        }

        if ($dueDate = request('due_date')) {
            $query->whereDate('due_date', $dueDate);
        }

        if ($userId = request('user_id')) {
            $query->whereHas('users', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            });
        }

        if ($boardId = request('board_id')) {
            $query->whereHas('column', function ($q) use ($boardId) {
                $q->where('board_id', $boardId);
            });
        }

        if ($columnId = request('column_id')) {
            $query->where('column_id', $columnId);
        }

        $tasks = $query->with('users')->get();

        return response()->json(TaskResource::collection($tasks));
    }
}
