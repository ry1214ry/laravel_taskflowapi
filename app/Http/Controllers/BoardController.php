<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBoardRequest;
use App\Http\Requests\UpdateBoardRequest;
use App\Http\Resources\BoardResource;
use App\Models\Board;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::where('user_id', auth()->id())->get();
        return response()->json(BoardResource::collection($boards));
    }

    public function store(StoreBoardRequest $request)
    {
        $board = Board::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json(new BoardResource($board), 201);
    }

    public function show(Board $board)
    {
        if ($board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $board->load('columns.tasks');

        return response()->json(new BoardResource($board));
    }

    public function update(UpdateBoardRequest $request, Board $board)
    {
        if ($board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $board->update($request->validated());

        return response()->json(new BoardResource($board));
    }

    public function destroy(Board $board)
    {
        if ($board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $board->delete();

        return response()->json(['message' => 'Board deleted']);
    }
}
