<?php

namespace App\Http\Requests;

use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class InvestigationReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    protected function receiptRules(?int $ignoreReceiptId = null): array
    {
        $receiptNumberRule = Rule::unique('investigation_receipts', 'receipt_number')
            ->where('investigation_type', $this->input('investigation_type'));
        if ($ignoreReceiptId !== null) {
            $receiptNumberRule->ignore($ignoreReceiptId);
        }

        return [
            'receipt_date' => ['required', 'date_format:Y-m-d'],
            'investigation_type' => ['required', Rule::in(['indoor', 'outdoor'])],
            'receipt_number' => ['required', 'string', 'max:255', $receiptNumberRule],
            'patient_name' => ['required', 'string', 'max:255'],
            'doctor_name' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $isDoctorOfSelectedType = User::query()
                        ->where('name', $value)
                        ->where('type', $this->input('investigation_type'))
                        ->whereHas('roles', function (Builder $query): void {
                            $query->where('name', 'doctor')->where('guard_name', 'web');
                        })
                        ->exists();

                    if (! $isDoctorOfSelectedType) {
                        $fail('Select a doctor whose type matches the investigation type.');
                    }
                },
            ],
            'contact_number' => ['required', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'array:investigation_id,investigation_order_item_id,discount,customer_requested_discount,agent_commission,doctor_commission,investigation_done_by_user_id'],
            'items.*.investigation_order_item_id' => ['nullable', 'integer', Rule::exists('investigation_order_items', 'id')],
            'items.*.investigation_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('investigations', 'id'),
            ],
            'items.*.discount' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'items.*.customer_requested_discount' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'items.*.agent_commission' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'items.*.doctor_commission' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'items.*.investigation_done_by_user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
        ];
    }
}
