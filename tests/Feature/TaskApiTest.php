<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task_successfully(): void
    {
        $taskData = [
            'title' => 'Nueva tarea de prueba',
            'description' => 'Descripción detallada de la tarea',
            'status' => 'pendiente',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJson([
                'data' => [
                    'title' => 'Nueva tarea de prueba',
                    'description' => 'Descripción detallada de la tarea',
                    'status' => 'pendiente',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Nueva tarea de prueba',
            'description' => 'Descripción detallada de la tarea',
            'status' => 'pendiente',
        ]);
    }

    public function test_can_create_task_without_description(): void
    {
        $taskData = [
            'title' => 'Tarea sin descripción',
            'status' => 'en progreso',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Tarea sin descripción',
                    'description' => null,
                    'status' => 'en progreso',
                ],
            ]);
    }

    public function test_can_create_task_without_status(): void
    {
        $taskData = [
            'title' => 'Tarea con status default',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Tarea con status default',
                    'status' => 'pendiente',
                ],
            ]);
    }


    public function test_fails_when_title_is_empty(): void
    {
        $taskData = [
            'description' => 'Descripción sin título',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_fails_when_title_exceeds_max_length(): void
    {
        $taskData = [
            'title' => str_repeat('a', 256), // 256 caracteres, máximo es 255
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_fails_when_status_is_invalid(): void
    {
        $taskData = [
            'title' => 'Tarea con status inválido',
            'status' => 'status_invalido',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    public function test_accepts_all_valid_status(): void
    {
        $validStatuses = ['pendiente', 'en progreso', 'completada'];

        foreach ($validStatuses as $status) {
            $taskData = [
                'title' => "Tarea con status {$status}",
                'status' => $status,
            ];

            $response = $this->postJson('/api/tasks', $taskData);

            $response->assertStatus(201)
                ->assertJson([
                    'data' => [
                        'status' => $status,
                    ],
                ]);
        }

        $this->assertDatabaseCount('tasks', 3);
    }

    public function test_can_list_all_tasks(): void
    {
        Task::factory()->create([
            'title' => 'Tarea 1',
            'status' => 'pendiente',
        ]);
        Task::factory()->create([
            'title' => 'Tarea 2',
            'status' => 'en progreso',
        ]);

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_returns_empty_array_when_no_tasks(): void
    {
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJson([]);
    }

    public function test_can_get_specific_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea específica',
            'description' => 'Descripción de la tarea',
            'status' => 'completada',
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'task' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJson([
                'task' => [
                    'id' => $task->id,
                    'title' => 'Tarea específica',
                    'description' => 'Descripción de la tarea',
                    'status' => 'completada',
                ],
            ]);
    }

    public function test_returns_404_when_task_not_found(): void
    {
        $response = $this->getJson('/api/tasks/999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Tarea no encontrada',
            ]);
    }

    public function test_can_update_task_successfully(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea original',
            'description' => 'Descripción original',
            'status' => 'pendiente',
        ]);

        $updateData = [
            'title' => 'Tarea actualizada',
            'description' => 'Descripción actualizada',
            'status' => 'completada',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'title',
                    'description',
                    'status',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Tarea actualizada',
            'description' => 'Descripción actualizada',
            'status' => 'completada',
        ]);
    }

    public function test_can_update_task_partially(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea original',
            'description' => 'Descripción original',
            'status' => 'pendiente',
        ]);

        $updateData = [
            'title' => 'Solo título actualizado',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Solo título actualizado',
            'description' => 'Descripción original',
            'status' => 'pendiente',
        ]);
    }

    public function test_fails_when_updating_with_empty_title(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea original',
        ]);

        $updateData = [
            'title' => '',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'El campo title no puede estar vacío.',
            ]);
    }

    public function test_fails_when_updating_title_exceeds_max_length(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea original',
        ]);

        $updateData = [
            'title' => str_repeat('a', 256),
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'El title no debe ser mayor a 255 caracteres.',
            ]);
    }

    public function test_fails_when_updating_with_invalid_status(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea original',
        ]);

        $updateData = [
            'status' => 'status_invalido',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Status inválido.',
            ]);
    }

    public function test_returns_404_when_updating_nonexistent_task(): void
    {
        $updateData = [
            'title' => 'Tarea actualizada',
        ];

        $response = $this->putJson('/api/tasks/999', $updateData);

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'La tarea no existe',
            ]);
    }

    public function test_can_delete_task_successfully(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea a eliminar',
        ]);

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'mensaje' => 'Tarea eliminada exitosamente',
                'deleted_id' => $task->id,
            ]);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_returns_404_when_deleting_nonexistent_task(): void
    {
        $response = $this->deleteJson('/api/tasks/999');

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'No se encontró la tarea',
            ]);
    }
}