<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_list_is_accessible(): void
    {
        $response = $this->get('/tasks');

        $response->assertStatus(200);
    }

    public function test_task_can_be_created(): void
    {
        $response = $this->post('/tasks', [
            'title' => 'Learn Laravel',
            'description' => 'Practice backend development',
            'status' => 'Pending',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Learn Laravel',
            'description' => 'Practice backend development',
            'status' => 'Pending',
        ]);
    }

    public function test_title_is_required(): void
    {
        $response = $this->post('/tasks', [
            'title' => '',
            'description' => 'Example description',
            'status' => 'Pending',
        ]);

        $response->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $response = $this->post('/tasks', [
            'title' => 'Learn Laravel',
            'description' => 'Example description',
            'status' => 'Invalid',
        ]);

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::create([
            'title' => 'Old Title',
            'description' => 'Old description',
            'status' => 'Pending',
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'New Title',
            'description' => 'Updated description',
            'status' => 'Completed',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'New Title',
            'description' => 'Updated description',
            'status' => 'Completed',
        ]);
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::create([
            'title' => 'Task to delete',
            'description' => 'Example description',
            'status' => 'Pending',
        ]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_task_status_can_be_toggled(): void
    {
        $task = Task::create([
            'title' => 'Learn Laravel',
            'status' => 'Pending',
        ]);

        $response = $this->patch(route('tasks.toggleStatus', $task));

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'Completed',
        ]);

        $this->patch(route('tasks.toggleStatus', $task));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'Pending',
        ]);
    }

    public function test_tasks_can_be_searched_by_title(): void
    {
        Task::create([
            'title' => 'Learn Laravel',
            'status' => 'Pending',
        ]);

        Task::create([
            'title' => 'Learn Java',
            'status' => 'Pending',
        ]);

        $response = $this->get('/tasks?search=laravel');

        $response->assertStatus(200);
        $response->assertSee('Learn Laravel');
        $response->assertDontSee('Learn Java');
    }
}
