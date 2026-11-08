<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvestigationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $investigationId = (int) $this->route('investigation');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('investigations', 'name')->ignore($investigationId),
            ],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        ];
    }
}
