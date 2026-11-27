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
            'option_type' => ['required', Rule::in(['dose', 'frequency', 'duration', 'instruction', 'meal_timing', 'advice', 'next_visit'])],
            'dosage_form_id' => ['nullable', 'integer', Rule::requiredIf(in_array($this->input('option_type'), ['dose', 'meal_timing'], true)), Rule::exists('dosages', 'id')],
            'route' => ['nullable', 'string', Rule::requiredIf($this->input('option_type') === 'dose'), Rule::in(['Oral', 'Ophthalmic'])],
            'dose' => ['nullable', 'string', 'max:100', Rule::requiredIf($this->input('option_type') === 'dose')],
            'frequency' => ['nullable', 'string', 'max:100', Rule::requiredIf($this->input('option_type') === 'frequency')],
            'duration' => ['nullable', 'string', 'max:100', Rule::requiredIf($this->input('option_type') === 'duration')],
            'instruction' => ['nullable', 'string', Rule::requiredIf($this->input('option_type') === 'instruction')],
            'meal_timing' => ['nullable', 'string', 'max:30', Rule::requiredIf($this->input('option_type') === 'meal_timing')],
            'advice' => ['nullable', 'string', 'max:5000', Rule::requiredIf($this->input('option_type') === 'advice'), Rule::unique('prescription_instruction_options', 'advice')->ignore($this->route('prescription_instruction_option') ?? $this->route('option'))],
            'next_visit' => ['nullable', 'string', 'max:100', Rule::requiredIf($this->input('option_type') === 'next_visit'), Rule::unique('prescription_instruction_options', 'next_visit')->ignore($this->route('prescription_instruction_option') ?? $this->route('option'))],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
