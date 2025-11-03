<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'filled', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', 'in:pendiente,en progreso,completada'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.filled' => 'El campo title no puede estar vacío.',
            'title.string' => 'El campo title debe ser texto.',
            'title.max' => 'El title no debe ser mayor a 255 caracteres.',
            'description.string' => 'La descripción debe ser texto.',
            'status.in' => 'Status inválido.',
        ];
    }
}
