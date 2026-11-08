<?php

namespace App\Http\Resources;

use App\Models\TechnicianCommission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin TechnicianCommission */
class TechnicianCommissionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'investigation_receipt_item_id' => $this->investigation_receipt_item_id,
            'technician_id' => $this->technician_id,
            'technician_name' => $this->technician_name ?? $this->technician?->name,
            'investigation_id' => $this->investigation_id,
            'investigation_name' => $this->investigation_name,
            'discount' => $this->receiptItem?->discount ?? '0.00',
            'commission_amount' => $this->commission_amount,
            'status' => $this->status,
            'receipt' => $this->whenLoaded('receiptItem', fn (): ?array => $this->receiptItem === null ? null : [
                'id' => $this->receiptItem->receipt?->id,
                'receipt_number' => $this->receiptItem->receipt?->receipt_number,
                'receipt_date' => $this->receiptItem->receipt?->receipt_date?->format('Y-m-d'),
                'patient_name' => $this->receiptItem->receipt?->patient_name,
                'contact_number' => $this->receiptItem->receipt?->contact_number,
                'doctor_name' => $this->receiptItem->receipt?->doctor_name,
            ]),
            'paid_at' => $this->paid_at?->toIso8601String(),
            'paid_by' => $this->whenLoaded('paidBy', fn (): ?array => $this->paidBy === null ? null : [
                'id' => $this->paidBy->id,
                'name' => $this->paidBy->name,
            ]),
            'payment_reference' => $this->payment_reference,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
        ];
    }
}
