<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveInvestigationOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'consultation' => ['sometimes', 'array'],
            'consultation.chief_complaint' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'consultation.affected_eye' => ['sometimes', 'nullable', 'in:Both,Right,Left,Not specified'],
            'consultation.visual_acuity' => ['sometimes', 'nullable', 'string', 'max:100'],
            'consultation.examination_findings' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'consultation.assessment' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'consultation.notes' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'items' => ['required', 'array', 'max:100'],
            'items.*.investigation_id' => ['required', 'integer', 'distinct', 'exists:investigations,id'],
            'items.*.doctor_discount' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'follow_up_plan' => ['sometimes', 'nullable', 'in:none,additional_prescription,operation'],
            'follow_up_note' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'operation_procedure' => ['sometimes', 'nullable', 'required_if:follow_up_plan,operation', 'string', 'max:255'],
            'operation_eye_side' => ['sometimes', 'nullable', 'required_if:follow_up_plan,operation', 'in:Both eyes,Right eye,Left eye'],
        ];
    }
}
