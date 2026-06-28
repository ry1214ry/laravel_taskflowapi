<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\User;
use Illuminate\Database\Seeder;

class BoardSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::where('email', 'alice@example.com')->first();

        Board::create([
            'user_id' => $alice->id,
            'title' => 'Project Alpha',
            'description' => 'Main project board for Alpha release',
        ]);

        Board::create([
            'user_id' => $alice->id,
            'title' => 'Personal Tasks',
            'description' => 'My personal to-do list',
        ]);

        $bob = User::where('email', 'bob@example.com')->first();

        Board::create([
            'user_id' => $bob->id,
            'title' => 'Marketing Campaign',
            'description' => 'Q3 marketing initiatives',
        ]);
    }
}
