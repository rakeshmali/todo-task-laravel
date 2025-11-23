<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Description is required only when it's being updated (present in request)
        // When marking as done, description is not required
        $rules = [
            'due_date' => ['nullable', 'date'],
            'done' => ['sometimes', 'boolean'],
        ];

        if ($this->has('description')) {
            $rules['description'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'description.required' => 'The description field is required.',
            'due_date.date' => 'The due date must be a valid date.',
        ];
    }

    /**
     * Get the error bag that should be used for validation errors.
     *
     * @return string
     */
    protected function errorBag(): string
    {
        // Use 'edit' error bag when updating from edit form (has description or due_date)
        // This ensures edit form errors don't show in create form
        if ($this->has('description') || $this->has('due_date')) {
            return 'edit';
        }
        
        return 'default';
    }
}

