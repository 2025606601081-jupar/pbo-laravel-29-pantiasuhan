<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LogisticsDistributionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'logistics_item_id' => ['required', 'exists:logistics_items,id'],
            'foster_child_id' => ['nullable', 'exists:foster_children,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'distributed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
