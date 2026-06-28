<?php

namespace Database\Seeders;

use App\Models\Column;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::where('email', 'alice@example.com')->first();
        $bob = User::where('email', 'bob@example.com')->first();
        $charlie = User::where('email', 'charlie@example.com')->first();

        $columns = Column::all();

        if ($columns->isEmpty()) {
            return;
        }

        $todo = $columns->firstWhere('title', 'To Do');
        $inProgress = $columns->firstWhere('title', 'In Progress');
        $done = $columns->firstWhere('title', 'Done');

        $taskData = [
            ['title' => 'Design landing page', 'description' => 'Create wireframes and mockups', 'priority' => 'high', 'due_date' => now()->addDays(7), 'position' => 0],
            ['title' => 'Set up CI/CD pipeline', 'description' => 'Configure GitHub Actions', 'priority' => 'medium', 'due_date' => now()->addDays(14), 'position' => 1],
            ['title' => 'Write API documentation', 'description' => 'Document all endpoints', 'priority' => 'low', 'due_date' => now()->addDays(21), 'position' => 2],
            ['title' => 'Implement user authentication', 'description' => 'Add login/register flows', 'priority' => 'high', 'due_date' => now()->addDays(3), 'position' => 0],
            ['title' => 'Create dashboard layout', 'description' => 'Build the main dashboard UI', 'priority' => 'medium', 'due_date' => null, 'position' => 1],
            ['title' => 'Database optimization', 'description' => 'Add indexes and optimize queries', 'priority' => 'low', 'due_date' => now()->addDays(30), 'position' => 2],
            ['title' => 'Fix login bug', 'description' => 'Session persistence issue', 'priority' => 'high', 'due_date' => now()->subDay(), 'position' => 0],
            ['title' => 'Update dependencies', 'description' => 'Upgrade Laravel and npm packages', 'priority' => 'medium', 'due_date' => now()->addDays(10), 'position' => 1],
            ['title' => 'Refactor controllers', 'description' => 'Move business logic to services', 'priority' => 'low', 'due_date' => null, 'position' => 0],
            ['title' => 'Add email notifications', 'description' => 'Notify users on task assignment', 'priority' => 'medium', 'due_date' => now()->addDays(5), 'position' => 2],
        ];

        $collections = [$todo, $inProgress, $done];
        $collections = array_filter($collections);

        foreach ($taskData as $i => $data) {
            $col = $collections[$i % count($collections)];
            if (!$col) continue;

            $task = $col->tasks()->create($data);

            $assignees = match ($i % 3) {
                0 => [$alice->id],
                1 => [$alice->id, $bob->id],
                2 => [$alice->id, $bob->id, $charlie->id],
            };
            $task->users()->attach($assignees);
        }
    }
}
