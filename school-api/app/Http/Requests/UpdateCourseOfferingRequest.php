<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseOfferingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['sometimes', 'integer', 'exists:courses,id'],
            'term_id' => ['sometimes', 'integer', 'exists:terms,id'],
            'instructor_id' => ['sometimes', 'nullable', 'integer', 'exists:instructors,id'],
            'capacity' => ['sometimes', 'integer', 'min:1'],
            'room' => ['sometimes', 'nullable', 'string', 'max:100'],
            'schedule_json' => ['sometimes', 'nullable', 'array'],
        ];
    }
}