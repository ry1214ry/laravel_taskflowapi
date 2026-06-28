<?php

namespace Database\Seeders;

use App\Models\Board;
use Illuminate\Database\Seeder;

class ColumnSeeder extends Seeder
{
    public function run(): void
    {
        $boards = Board::all();

        foreach ($boards as $board) {
            $board->columns()->createMany([
                ['title' => 'To Do', 'position' => 0],
                ['title' => 'In Progress', 'position' => 1],
                ['title' => 'Done', 'position' => 2],
            ]);
        }
    }
}
