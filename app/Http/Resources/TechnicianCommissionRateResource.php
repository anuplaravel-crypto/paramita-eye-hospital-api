<?php

namespace App\Http\Resources;

use App\Models\TechnicianCommissionRate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin TechnicianCommissionRate */
class TechnicianCommissionRateResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'investigation_id' => $this->investigation_id,
            'investigation' => $this->whenLoaded('investigation', fn (): ?array => $this->investigation === null ? null : [
                'id' => $this->investigation->id,
                'name' => $this->investigation->name,
            ]),
            'commission_amount' => $this->commission_amount,
            'is_active' => $this->is_active,
            'commissions_count' => $this->whenCounted('commissions'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
