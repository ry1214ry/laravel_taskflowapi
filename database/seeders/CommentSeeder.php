<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::where('email', 'alice@example.com')->first();
        $bob = User::where('email', 'bob@example.com')->first();
        $users = [$alice, $bob];

        $tasks = Task::all();

        $messages = [
            'Started working on this.',
            'Need more context on the requirements.',
            'PR is ready for review.',
            'This is blocked by the auth module.',
            'Updated the implementation.',
            'Can we discuss this in the standup?',
            'Looks good to me.',
            'Added tests for this feature.',
            'Please review when you get a chance.',
            'Fixed the edge case mentioned in the comments.',
        ];

        foreach ($tasks as $task) {
            $count = rand(1, 3);
            for ($i = 0; $i < $count; $i++) {
                $task->comments()->create([
                    'user_id' => $users[array_rand($users)]->id,
                    'message' => $messages[array_rand($messages)],
                ]);
            }
        }
    }
}
