<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $id = $this->route('program')?->id;
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:50', "unique:programs,code,{$id}"],
            'level' => ['sometimes', 'string', 'max:50'],
            'department_id' => ['sometimes', 'integer', 'exists:departments,id'],
        ];
    }
}