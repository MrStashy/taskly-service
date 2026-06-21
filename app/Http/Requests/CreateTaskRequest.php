<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateTaskRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'unique:tasks,title', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:to_do,in_progress,done'],
            'due_date' => ['required', 'date', 'after:now']
        ];
    }
}
