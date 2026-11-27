<?php

namespace App\Http\Resources;

use App\Models\PrescriptionInstructionOption;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PrescriptionInstructionOption */
class PrescriptionInstructionOptionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'option_type' => $this->option_type,
            'dosage_form_id' => $this->dosage_form_id,
            'route' => $this->route,
            'dosage_form' => $this->whenLoaded('dosageForm', fn () => $this->dosageForm === null ? null : [
                'id' => $this->dosageForm->id,
                'name' => $this->dosageForm->name,
            ]),
            'dose' => $this->dose,
            'frequency' => $this->frequency,
            'duration' => $this->duration,
            'instruction' => $this->instruction,
            'meal_timing' => $this->meal_timing,
            'advice' => $this->advice,
            'next_visit' => $this->next_visit,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
