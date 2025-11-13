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

    // Tests para GET /api/tasks
    public function test_can_list_all_tasks(): void
    {
        // Crear algunas tareas de prueba
        Task::factory()->create([
            'title' => 'Primera tarea',
            'description' => 'Descripción 1',
            'status' => 'pendiente',
        ]);

        Task::factory()->create([
            'title' => 'Segunda tarea',
            'description' => 'Descripción 2',
            'status' => 'en progreso',
        ]);

        Task::factory()->create([
            'title' => 'Tercera tarea',
            'description' => 'Descripción 3',
            'status' => 'completada',
        ]);

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'status',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);
    }

    public function test_returns_empty_array_when_no_tasks(): void
    {
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJson(['data' => []]);
    }

    // Tests para GET /api/tasks/{id}
    public function test_can_get_single_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea específica',
            'description' => 'Descripción específica',
            'status' => 'pendiente',
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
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
                    'id' => $task->id,
                    'title' => 'Tarea específica',
                    'description' => 'Descripción específica',
                    'status' => 'pendiente',
                ],
            ]);
    }

    public function test_fails_when_task_not_found(): void
    {
        $response = $this->getJson('/api/tasks/999999');

        $response->assertStatus(404);
    }

    // Tests para PUT /api/tasks/{id}
    public function test_can_update_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Título original',
            'description' => 'Descripción original',
            'status' => 'pendiente',
        ]);

        $updateData = [
            'title' => 'Título actualizado',
            'description' => 'Descripción actualizada',
            'status' => 'completada',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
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
                    'title' => 'Título actualizado',
                    'description' => 'Descripción actualizada',
                    'status' => 'completada',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Título actualizado',
            'description' => 'Descripción actualizada',
            'status' => 'completada',
        ]);
    }

    public function test_can_update_task_partial(): void
    {
        $task = Task::factory()->create([
            'title' => 'Título original',
            'description' => 'Descripción original',
            'status' => 'pendiente',
        ]);

        // Solo actualizar el título
        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Solo título nuevo',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Solo título nuevo',
            'description' => 'Descripción original',
            'status' => 'pendiente',
        ]);

        // Solo actualizar el status
        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'completada',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'completada',
        ]);
    }

    public function test_fails_update_with_invalid_data(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea original',
            'status' => 'pendiente',
        ]);

        // Título vacío
        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => '',
        ]);

        $response->assertStatus(422);

        // Título muy largo
        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => str_repeat('a', 256),
        ]);

        $response->assertStatus(422);

        // Status inválido
        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'status_invalido',
        ]);

        $response->assertStatus(422);
    }

    public function test_fails_update_nonexistent_task(): void
    {
        $response = $this->putJson('/api/tasks/999999', [
            'title' => 'Nuevo título',
        ]);

        $response->assertStatus(404);
    }

    // Tests para DELETE /api/tasks/{id}
    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Tarea a eliminar',
            'description' => 'Esta tarea será eliminada',
            'status' => 'pendiente',
        ]);

        $taskId = $task->id;

        $response = $this->deleteJson("/api/tasks/{$taskId}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'mensaje',
                'deleted_id',
            ])
            ->assertJson([
                'mensaje' => 'Tarea eliminada exitosamente',
                'deleted_id' => $taskId,
            ]);

        $this->assertDatabaseMissing('tasks', [
            'id' => $taskId,
        ]);
    }

    public function test_fails_delete_nonexistent_task(): void
    {
        $response = $this->deleteJson('/api/tasks/999999');

        $response->assertStatus(404);
    }
}