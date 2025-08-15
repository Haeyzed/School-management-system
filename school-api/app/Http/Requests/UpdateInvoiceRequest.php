<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'currency' => ['sometimes', 'string', 'size:3'],
            'due_date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'in:draft,issued,paid,overdue,void'],
        ];
    }
}