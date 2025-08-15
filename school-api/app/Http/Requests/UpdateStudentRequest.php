<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateStudentRequest
 */
class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id;

        return [
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'student_number' => ['sometimes', 'string', 'max:50', "unique:students,student_number,{$studentId}"],
            'status' => ['sometimes', 'in:active,suspended,graduated,withdrawn'],
            'program_id' => ['sometimes', 'nullable', 'integer', 'exists:programs,id'],
            'admission_date' => ['sometimes', 'date'],
            'graduation_date' => ['sometimes', 'nullable', 'date', 'after:admission_date'],
        ];
    }
}