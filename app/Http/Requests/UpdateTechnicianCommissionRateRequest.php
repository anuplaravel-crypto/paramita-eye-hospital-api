<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTechnicianCommissionRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rateId = (int) $this->route('technician_commission_rate');

        return [
            'investigation_id' => [
                'required',
                'integer',
                'exists:investigations,id',
                Rule::unique('technician_commission_rates', 'investigation_id')->ignore($rateId),
            ],
            'commission_amount' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
