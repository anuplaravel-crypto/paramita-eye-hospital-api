<?php

namespace App\Http\Resources;

use App\Models\InvestigationReceiptItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin InvestigationReceiptItem
 */
class InvestigationReceiptItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'investigation_id' => $this->investigation_id,
            'investigation_order_item_id' => $this->investigation_order_item_id,
            'investigation' => $this->whenLoaded('investigation', fn (): ?array => $this->investigation === null ? null : [
                'id' => $this->investigation->id,
                'name' => $this->investigation->name,
            ]),
            'price' => $this->price,
            'discount' => $this->discount,
            'customer_requested_discount' => $this->customer_requested_discount,
            'agent_commission' => $this->agent_commission,
            'doctor_commission' => $this->doctor_commission,
            'technician_commission' => $this->whenLoaded('technicianCommission', fn (): string => (string) ($this->technicianCommission?->commission_amount ?? '0.00')),
            'technician_id' => $this->whenLoaded('technicianCommission', fn (): ?int => $this->technicianCommission?->technician_id),
            'technician_name' => $this->whenLoaded('technicianCommission', fn (): ?string => $this->technicianCommission?->technician_name),
            'investigation_done_by_user_id' => $this->investigation_done_by_user_id,
            'status' => $this->status,
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'cancelled_by_user_id' => $this->cancelled_by_user_id,
            'investigation_done_by' => $this->whenLoaded('investigationDoneBy', fn (): ?array => $this->investigationDoneBy === null ? null : [
                'id' => $this->investigationDoneBy->id,
                'name' => $this->investigationDoneBy->name,
            ]),
        ];
    }
}
