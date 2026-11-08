<?php

namespace App\Http\Resources;

use App\Models\Investigation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Investigation
 */
class InvestigationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'receipt_items_count' => $this->whenCounted('receiptItems'),
        ];
    }
}
