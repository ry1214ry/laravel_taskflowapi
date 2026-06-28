<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token']);
    }

    public function test_can_login()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['user', 'token']);
    }

    public function test_can_get_profile()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/user');

        $response->assertStatus(200)
            ->assertJsonStructure(['id', 'name', 'email']);
    }

    public function test_can_create_board()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/boards', [
            'title' => 'My Board',
            'description' => 'A test board',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['id', 'title', 'description']);
    }

    public function test_can_create_column_and_task()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $board = $user->boards()->create(['title' => 'Board', 'description' => '']);

        $colResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/boards/{$board->id}/columns", [
            'title' => 'To Do',
        ]);

        $colResponse->assertStatus(201);
        $columnId = $colResponse->json('id');

        $taskResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/columns/{$columnId}/tasks", [
            'title' => 'My Task',
            'priority' => 'high',
        ]);

        $taskResponse->assertStatus(201)
            ->assertJsonPath('title', 'My Task')
            ->assertJsonPath('priority', 'high');
    }

    public function test_can_search_tasks()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $board = $user->boards()->create(['title' => 'Board', 'description' => '']);
        $column = $board->columns()->create(['title' => 'Col', 'position' => 0]);
        $column->tasks()->create(['title' => 'Find me', 'position' => 0]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?title=Find');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }
}
