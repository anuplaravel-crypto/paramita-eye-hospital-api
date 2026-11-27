<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'staff']) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'patient_id' => ['nullable', 'integer', Rule::exists('patients', 'id')],
            'name' => ['required_without:patient_id', 'string', 'max:255'],
            'age' => ['required_without:patient_id', 'integer', 'min:0', 'max:130'],
            'gender' => ['required_without:patient_id', 'in:male,female,other'],
            'phone' => ['required_without:patient_id', 'string', 'max:20', 'regex:/^(?:\+?880)?0?1[3-9]\d{8}$/'],
        ];
    }
}
