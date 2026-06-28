<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderColumnsRequest;
use App\Http\Requests\StoreColumnRequest;
use App\Http\Requests\UpdateColumnRequest;
use App\Http\Resources\ColumnResource;
use App\Models\Board;
use App\Models\Column;

class ColumnController extends Controller
{
    public function store(StoreColumnRequest $request, Board $board)
    {
        if ($board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $position = $request->position ?? $board->columns()->max('position') + 1;

        $column = $board->columns()->create([
            'title' => $request->title,
            'position' => $position,
        ]);

        return response()->json(new ColumnResource($column), 201);
    }

    public function update(UpdateColumnRequest $request, Column $column)
    {
        if ($column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $column->update($request->validated());

        return response()->json(new ColumnResource($column));
    }

    public function destroy(Column $column)
    {
        if ($column->board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $column->delete();

        return response()->json(['message' => 'Column deleted']);
    }

    public function reorder(ReorderColumnsRequest $request, Board $board)
    {
        if ($board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        foreach ($request->columns as $col) {
            Column::where('id', $col['id'])
                ->where('board_id', $board->id)
                ->update(['position' => $col['position']]);
        }

        return response()->json(['message' => 'Columns reordered']);
    }
}
