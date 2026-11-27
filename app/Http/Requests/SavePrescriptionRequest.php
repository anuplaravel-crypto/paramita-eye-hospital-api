<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'stage' => ['required', 'in:initial,follow_up'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'consultation' => ['sometimes', 'array'],
            'consultation.chief_complaint' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'consultation.affected_eye' => ['sometimes', 'nullable', 'in:Both,Right,Left,Not specified'],
            'consultation.visual_acuity' => ['sometimes', 'nullable', 'string', 'max:100'],
            'consultation.examination_findings' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'consultation.assessment' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'consultation.notes' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.id' => ['sometimes', 'nullable', 'integer'],
            'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'items.*.strength' => ['sometimes', 'nullable', 'string', 'max:100'],
            'items.*.route' => ['sometimes', 'nullable', 'string', 'max:40'],
            'items.*.dose' => ['sometimes', 'nullable', 'string', 'max:100'],
            'items.*.frequency' => ['sometimes', 'nullable', 'string', 'max:100'],
            'items.*.duration' => ['sometimes', 'nullable', 'string', 'max:100'],
            'items.*.meal_timing' => ['sometimes', 'nullable', 'string', 'max:100'],
            'items.*.quantity' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'items.*.eye_side' => ['sometimes', 'nullable', 'string', 'max:20'],
            'items.*.instructions' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'items.*.advice' => ['sometimes', 'nullable', 'array', 'max:100'],
            'items.*.advice.*' => ['string', 'max:5000'],
            'items.*.next_visit' => ['sometimes', 'nullable', 'string', 'max:100'],
        ];
    }
}
