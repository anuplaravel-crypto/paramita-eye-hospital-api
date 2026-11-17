<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'chief_complaint' => ['required', 'string', 'max:10000'],
            'affected_eye' => ['sometimes', 'nullable', Rule::in(['Both', 'Right', 'Left', 'Not specified'])],
            'visual_acuity' => ['sometimes', 'nullable', 'string', 'max:100'],
            'examination_findings' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'assessment' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:20000'],
        ];
    }
}
