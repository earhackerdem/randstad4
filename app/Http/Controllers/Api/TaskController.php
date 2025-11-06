<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Set default status if not provided
        if (! isset($validated['status'])) {
            $validated['status'] = 'pendiente';
        }

        $task = Task::create($validated);

        return response()->json([
            'data' => $task,
        ], 201);
    }
}
