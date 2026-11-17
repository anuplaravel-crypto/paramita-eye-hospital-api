<?php

namespace App\Http\Resources;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Medicine */
class MedicineResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'generic_name' => $this->generic_name,
            'brand_name' => $this->brand_name,
            'strength' => $this->strength,
            'dosage_form' => $this->dosage_form,
            'category' => $this->category,
            'route' => $this->route,
            'is_active' => $this->is_active,
            'notes' => $this->notes,
            'prescription_items_count' => $this->whenCounted('prescriptionItems'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
