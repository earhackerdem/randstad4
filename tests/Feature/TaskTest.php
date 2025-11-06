<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Crear tarea con datos válidos
     * Arrange: Preparar datos válidos
     * Act: Hacer POST request a /api/tasks
     * Assert: Verificar respuesta 201 y datos guardados
     */
    public function test_can_create_task_with_valid_data(): void
    {
        // Arrange
        $taskData = [
            'title' => 'Tarea de prueba',
            'description' => 'Descripción de la tarea',
            'status' => 'pendiente',
        ];

        // Act
        $response = $this->postJson('/api/tasks', $taskData);

        // Assert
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
                    'description' => 'Descripción de la tarea',
                    'status' => 'pendiente',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Tarea de prueba',
            'description' => 'Descripción de la tarea',
            'status' => 'pendiente',
        ]);
    }

    /**
     * Test: Validar campo title requerido
     * Arrange: Preparar datos sin title
     * Act: Hacer POST request a /api/tasks
     * Assert: Verificar respuesta 422 y mensaje de error
     */
    public function test_title_is_required(): void
    {
        // Arrange
        $taskData = [
            'description' => 'Descripción sin título',
        ];

        // Act
        $response = $this->postJson('/api/tasks', $taskData);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    /**
     * Test: Validar campo title máximo 255 caracteres
     * Arrange: Preparar datos con title muy largo
     * Act: Hacer POST request a /api/tasks
     * Assert: Verificar respuesta 422 y mensaje de error
     */
    public function test_title_must_not_exceed_255_characters(): void
    {
        // Arrange
        $taskData = [
            'title' => str_repeat('a', 256),
        ];

        // Act
        $response = $this->postJson('/api/tasks', $taskData);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    /**
     * Test: Validar campo description opcional
     * Arrange: Preparar datos sin description
     * Act: Hacer POST request a /api/tasks
     * Assert: Verificar respuesta 201 y tarea creada sin description
     */
    public function test_description_is_optional(): void
    {
        // Arrange
        $taskData = [
            'title' => 'Tarea sin descripción',
        ];

        // Act
        $response = $this->postJson('/api/tasks', $taskData);

        // Assert
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'status',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJson([
                'data' => [
                    'title' => 'Tarea sin descripción',
                    'status' => 'pendiente',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Tarea sin descripción',
            'description' => null,
        ]);
    }

    /**
     * Test: Validar valores de status permitidos
     * Arrange: Preparar datos con status inválido
     * Act: Hacer POST request a /api/tasks
     * Assert: Verificar respuesta 422 y mensaje de error
     */
    public function test_status_must_be_valid_value(): void
    {
        // Arrange
        $taskData = [
            'title' => 'Tarea con status inválido',
            'status' => 'status-invalido',
        ];

        // Act
        $response = $this->postJson('/api/tasks', $taskData);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    /**
     * Test: Validar status permitidos (pendiente, en progreso, completada)
     * Arrange: Preparar datos con cada status válido
     * Act: Hacer POST request a /api/tasks
     * Assert: Verificar respuesta 201 para cada status válido
     */
    public function test_can_create_task_with_valid_status_values(): void
    {
        // Arrange & Act & Assert para 'pendiente'
        $response1 = $this->postJson('/api/tasks', [
            'title' => 'Tarea pendiente',
            'status' => 'pendiente',
        ]);
        $response1->assertStatus(201);

        // Arrange & Act & Assert para 'en progreso'
        $response2 = $this->postJson('/api/tasks', [
            'title' => 'Tarea en progreso',
            'status' => 'en progreso',
        ]);
        $response2->assertStatus(201);

        // Arrange & Act & Assert para 'completada'
        $response3 = $this->postJson('/api/tasks', [
            'title' => 'Tarea completada',
            'status' => 'completada',
        ]);
        $response3->assertStatus(201);
    }

    /**
     * Test: Validar default de status = 'pendiente'
     * Arrange: Preparar datos sin status
     * Act: Hacer POST request a /api/tasks
     * Assert: Verificar respuesta 201 y status = 'pendiente'
     */
    public function test_status_defaults_to_pendiente_when_not_provided(): void
    {
        // Arrange
        $taskData = [
            'title' => 'Tarea sin status',
        ];

        // Act
        $response = $this->postJson('/api/tasks', $taskData);

        // Assert
        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'title' => 'Tarea sin status',
                    'status' => 'pendiente',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Tarea sin status',
            'status' => 'pendiente',
        ]);
    }
}

