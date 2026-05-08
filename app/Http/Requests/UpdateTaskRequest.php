<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'required', Rule::in(['pending', 'in_progress', 'completed'])],
            'priority' => ['sometimes', 'required', Rule::in(config('tasks.priorities'))],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
            'project_id' => ['sometimes', 'required', 'exists:projects,id'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}