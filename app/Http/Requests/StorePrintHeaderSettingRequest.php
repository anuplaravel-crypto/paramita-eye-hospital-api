<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePrintHeaderSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'document_type' => ['required', Rule::in(['consultation_prescription', 'investigation']), Rule::unique('print_header_settings', 'document_type')],
            ...$this->contentRules(),
        ];
    }

    /** @return array<string, mixed> */
    private function contentRules(): array
    {
        return [
            'left_title_bn' => ['nullable', 'string', 'max:150'],
            'left_subtitle_bn' => ['nullable', 'string', 'max:150'],
            'left_details_bn' => ['nullable', 'array'],
            'left_details_bn.*' => ['string', 'max:255'],
            'center_title_bn' => [Rule::requiredIf($this->input('document_type') === 'consultation_prescription'), 'nullable', 'string', 'max:180'],
            'center_title_en' => [Rule::requiredIf($this->input('document_type') === 'investigation'), 'nullable', 'string', 'max:180'],
            'center_subtitle_bn' => ['nullable', 'string', 'max:180'],
            'registration_no' => ['nullable', 'string', 'max:80'],
            'address_bn' => ['nullable', 'string', 'max:1000'],
            'opening_hours_bn' => ['nullable', 'array'],
            'opening_hours_bn.*' => ['string', 'max:255'],
            'right_title_en' => ['nullable', 'string', 'max:180'],
            'right_subtitle_en' => ['nullable', 'string', 'max:180'],
            'right_details_en' => ['nullable', 'array'],
            'right_details_en.*' => ['string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'logo_path' => ['nullable', 'string', 'max:2048'],
            'accent_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
