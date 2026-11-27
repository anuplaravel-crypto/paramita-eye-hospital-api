<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVisualAcuityOptionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['value' => is_string($this->input('value')) ? trim($this->input('value')) : $this->input('value')]);
    }

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $eyeSide = $this->input('eye_side');
        $column = $eyeSide === 'left_eye' ? 'left_eye' : 'right_eye';

        return [
            'eye_side' => ['required', Rule::in(['left_eye', 'right_eye'])],
            'value' => ['required', 'string', 'max:30', 'not_regex:/^custom$/i', Rule::unique('visual_acuity_options', $column)->ignore((int) $this->route('visual_acuity_option'))],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
