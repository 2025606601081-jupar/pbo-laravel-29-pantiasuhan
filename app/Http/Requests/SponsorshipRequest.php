<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SponsorshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sponsor_id' => ['required', 'exists:sponsors,id'],
            'foster_child_id' => ['required', 'exists:foster_children,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'frequency' => ['required', Rule::in(['monthly', 'quarterly', 'yearly'])],
            'next_due_date' => ['required', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
