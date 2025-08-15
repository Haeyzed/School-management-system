<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateEnrollmentRequest
 */
class UpdateEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['sometimes', 'integer', 'exists:students,id'],
            'course_offering_id' => ['sometimes', 'integer', 'exists:course_offerings,id'],
            'status' => ['sometimes', 'in:enrolled,waitlisted,dropped'],
        ];
    }
}