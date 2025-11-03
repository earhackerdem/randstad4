<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:pendiente,en progreso,completada'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El campo title es requerido.',
            'title.max' => 'El title no debe ser mayor a 255 caracteres.',
            'description.string' => 'La descripción debe ser una cadena de texto.',
            'status.in' => 'El status debe ser uno de: pendiente, en progreso, completada',
        ];
    }
}
