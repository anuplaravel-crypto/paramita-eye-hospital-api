<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrescriptionIntakeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'staff']) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('patient_phone'))) {
            $this->merge(['patient_phone' => preg_replace('/[\s()-]+/', '', $this->input('patient_phone'))]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_age' => ['required', 'integer', 'min:0', 'max:130'],
            'patient_gender' => ['required', 'in:male,female,other'],
            'patient_phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+?880)?0?1[3-9]\d{8}$/'],
        ];
    }
}
