<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task_with_valid_data(): void
    {
        $taskData = [
            'title' => 'Tarea de prueba',
            'description' => 'Esta es una descripción de prueba',
            'status' => 'pendiente',
        ];

        $response = $this->postJson('/api/v1/tasks', $taskData);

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
                    'title' => 'Tarea de prueba',
                    'description' => 'Esta es una descripción de prueba',
                    'status' => 'pendiente',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Tarea de prueba',
            'description' => 'Esta es una descripción de prueba',
            'status' => 'pendiente',
        ]);
    }

    public function test_cannot_create_task_without_title(): void
    {
        $taskData = [
            'description' => 'Esta es una descripción sin título',
        ];

        $response = $this->postJson('/api/v1/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseMissing('tasks', [
            'description' => 'Esta es una descripción sin título',
        ]);
    }

    public function test_can_create_task_with_nullable_description(): void
    {
        $taskData = [
            'title' => 'Tarea sin descripción',
        ];

        $response = $this->postJson('/api/v1/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJson([
                'data' => [
                    'title' => 'Tarea sin descripción',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Tarea sin descripción',
            'description' => null,
            'status' => 'pendiente',
        ]);
    }

    public function test_can_create_task_with_valid_status(): void
    {
        $validStatuses = ['pendiente', 'en progreso', 'completada'];

        foreach ($validStatuses as $status) {
            $taskData = [
                'title' => "Tarea con status {$status}",
                'status' => $status,
            ];

            $response = $this->postJson('/api/v1/tasks', $taskData);

            $response->assertStatus(201)
                ->assertJson([
                    'data' => [
                        'status' => $status,
                    ],
                ]);

            $this->assertDatabaseHas('tasks', [
                'title' => "Tarea con status {$status}",
                'status' => $status,
            ]);
        }
    }

    public function test_cannot_create_task_with_invalid_status(): void
    {
        $taskData = [
            'title' => 'Tarea con status inválido',
            'status' => 'status_invalido',
        ];

        $response = $this->postJson('/api/v1/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseMissing('tasks', [
            'title' => 'Tarea con status inválido',
            'status' => 'status_invalido',
        ]);
    }

    public function test_title_max_length_validation(): void
    {
        $taskData = [
            'title' => str_repeat('a', 256),
        ];

        $response = $this->postJson('/api/v1/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseMissing('tasks', [
            'title' => str_repeat('a', 256),
        ]);
    }

    public function test_title_exactly_255_characters_is_valid(): void
    {
        $title = str_repeat('a', 255);
        $taskData = [
            'title' => $title,
        ];

        $response = $this->postJson('/api/v1/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => $title,
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => $title,
        ]);
    }
}
