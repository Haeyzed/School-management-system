<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class StoreStudentRequest
 */
class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'student_number' => ['required', 'string', 'max:50', 'unique:students,student_number'],
            'status' => ['required', 'in:active,suspended,graduated,withdrawn'],
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'admission_date' => ['required', 'date'],
            'graduation_date' => ['nullable', 'date', 'after:admission_date'],
        ];
    }
}