<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseOfferingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'term_id' => ['required', 'integer', 'exists:terms,id'],
            'instructor_id' => ['nullable', 'integer', 'exists:instructors,id'],
            'capacity' => ['required', 'integer', 'min:1'],
            'room' => ['nullable', 'string', 'max:100'],
            'schedule_json' => ['nullable', 'array'],
        ];
    }
}