<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->is('api/tasks/*') && str_contains($e->getMessage(), 'No query results for model')) {
                if ($request->isMethod('PUT') || $request->isMethod('PATCH')) {
                    return response()->json([
                        'message' => 'La tarea no existe',
                    ], 404);
                } elseif ($request->isMethod('DELETE')) {
                    return response()->json([
                        'error' => 'No se encontró la tarea',
                    ], 404);
                } else {
                    return response()->json([
                        'message' => 'Tarea no encontrada',
                    ], 404);
                }
            }
        });
    })->create();
