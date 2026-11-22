<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePrescriptionInstructionOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'option_type' => ['required', Rule::in(['dose', 'frequency', 'duration', 'instruction'])],
            'dosage_form_id' => ['nullable', 'integer', Rule::requiredIf($this->input('option_type') === 'dose'), Rule::exists('dosages', 'id')],
            'dose' => ['nullable', 'string', 'max:100', Rule::requiredIf($this->input('option_type') === 'dose')],
            'frequency' => ['nullable', 'string', 'max:100', Rule::requiredIf($this->input('option_type') === 'frequency')],
            'duration' => ['nullable', 'string', 'max:100', Rule::requiredIf($this->input('option_type') === 'duration')],
            'instruction' => ['nullable', 'string', Rule::requiredIf($this->input('option_type') === 'instruction')],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
