<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DailyInvestigationReceiptSummaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d'],
            'investigation_id' => ['sometimes', 'integer', 'exists:investigations,id'],
        ];
    }
}
