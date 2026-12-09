<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EducationRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'foster_child_id' => ['required', 'exists:foster_children,id'],
            'school_name' => ['required', 'string', 'max:150'],
            'grade' => ['required', 'string', 'max:60'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['enrolled', 'graduated', 'on_leave'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
