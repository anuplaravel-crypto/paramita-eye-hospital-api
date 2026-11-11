<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvestigationReportSummaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'from_date' => ['required', 'date_format:Y-m-d'],
            'to_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:from_date'],
            'investigation_id' => ['sometimes', 'nullable', 'integer', 'exists:investigations,id'],
            'investigation_type' => ['sometimes', 'nullable', 'in:indoor,outdoor'],
            'doctor_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'technician_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
        ];
    }
}
