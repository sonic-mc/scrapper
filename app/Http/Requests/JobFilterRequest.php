<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add auth logic if needed
    }

    public function rules(): array
    {
        return [
            'keyword'   => ['nullable', 'string', 'max:255'],
            'company'   => ['nullable', 'string', 'max:255'],
            'source'    => ['nullable', 'string', 'max:255'],
            'category'  => ['nullable', 'string', 'max:255'],
            'from_date' => ['nullable', 'date'],
            'to_date'   => ['nullable', 'date', 'after_or_equal:from_date'],
        ];
    }
}
