<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HealthRecordRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['vaccinations_complete' => $this->boolean('vaccinations_complete')]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'foster_child_id' => ['required', 'exists:foster_children,id'],
            'recorded_at' => ['required', 'date', 'before_or_equal:today'],
            'weight_kg' => ['nullable', 'numeric', 'gt:0', 'max:300'],
            'height_cm' => ['nullable', 'numeric', 'gt:0', 'max:250'],
            'vaccinations_complete' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
