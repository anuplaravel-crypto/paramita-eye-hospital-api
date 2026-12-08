<?php

namespace App\Http\Requests;

use App\Models\Diagnosis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDiagnosisRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'category' => is_string($this->input('category')) ? trim($this->input('category')) : $this->input('category'),
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'category' => ['required', 'string', Rule::in(Diagnosis::CATEGORIES)],
            'name' => ['required', 'string', 'max:255', Rule::unique('diagnoses', 'name')
                ->where('category', $this->input('category'))
                ->ignore((int) $this->route('diagnosis'))],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
