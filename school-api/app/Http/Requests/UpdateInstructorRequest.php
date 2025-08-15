<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $id = $this->route('instructor')?->id;
        return [
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'department_id' => ['sometimes', 'nullable', 'integer', 'exists:departments,id'],
            'employee_number' => ['sometimes', 'string', 'max:50', "unique:instructors,employee_number,{$id}"],
            'title' => ['sometimes', 'nullable', 'string', 'max:50'],
        ];
    }
}