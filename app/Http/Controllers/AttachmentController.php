<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadAttachmentRequest;
use App\Http\Resources\AttachmentResource;
use App\Models\Attachment;
use App\Models\Task;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function index(Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json(AttachmentResource::collection($task->attachments));
    }

    public function store(UploadAttachmentRequest $request, Task $task)
    {
        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        $attachment = $task->attachments()->create([
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
        ]);

        return response()->json(new AttachmentResource($attachment), 201);
    }

    public function destroy(Attachment $attachment)
    {
        $task = $attachment->task;

        if ($task->column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return response()->json(['message' => 'Attachment deleted']);
    }
}
