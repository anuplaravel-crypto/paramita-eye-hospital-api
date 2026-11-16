<?php

namespace App\Http\Resources;

use App\Models\InvestigationReceipt;
use App\Models\InvestigationReceiptItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin InvestigationReceipt
 */
class InvestigationReceiptResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'receipt_date' => $this->receipt_date?->format('Y-m-d'),
            'investigation_type' => $this->investigation_type,
            'receipt_number' => $this->receipt_number,
            'patient_name' => $this->patient_name,
            'doctor_name' => $this->doctor_name,
            'updated_by' => $this->updated_by,
            'updated_by_user' => $this->whenLoaded('updatedBy', fn (): ?array => $this->updatedBy === null ? null : [
                'id' => $this->updatedBy->id,
                'name' => $this->updatedBy->name,
            ]),
            'contact_number' => $this->contact_number,
            'items' => $this->whenLoaded('items', fn () => InvestigationReceiptItemResource::collection($this->items->where('status', 'active')->values())),
            'cancelled_items' => $this->whenLoaded('items', fn () => InvestigationReceiptItemResource::collection($this->items->where('status', 'cancelled')->values())),
            'cancelled_item_count' => $this->whenLoaded('items', fn (): int => $this->items->where('status', 'cancelled')->count()),
            'actual_fees' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) $item->price), 2, '.', '')
            ),
            'discount' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) $item->discount), 2, '.', '')
            ),
            'doctor_commission' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) ($item->doctor_commission ?? 0)), 2, '.', '')
            ),
            'agent_commission' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) ($item->agent_commission ?? 0)), 2, '.', '')
            ),
            'customer_requested_discount' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) $item->customer_requested_discount), 2, '.', '')
            ),
            'payable_amount' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) $item->price - (float) $item->discount - (float) $item->customer_requested_discount), 2, '.', '')
            ),
            'subtotal' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) $item->price), 2, '.', '')
            ),
            'total_discount' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) $item->discount + (float) $item->customer_requested_discount), 2, '.', '')
            ),
            'total' => $this->whenLoaded(
                'items',
                fn (): string => number_format($this->items->where('status', 'active')->sum(fn (InvestigationReceiptItem $item): float => (float) $item->price - (float) $item->discount - (float) $item->customer_requested_discount), 2, '.', '')
            ),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
