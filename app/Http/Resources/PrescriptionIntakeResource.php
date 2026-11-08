<?php

namespace App\Http\Resources;

use App\Models\PrescriptionIntake;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PrescriptionIntake */
class PrescriptionIntakeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'prescription_number' => 'RX-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT),
            'patient_id' => $this->patient_id,
            'patient_name' => $this->patient_name,
            'patient_age' => $this->patient_age,
            'patient_gender' => $this->patient_gender,
            'patient_phone' => $this->patient_phone,
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'status' => $this->status,
            'created_by' => $this->whenLoaded('createdBy', fn (): ?array => $this->createdBy === null ? null : [
                'id' => $this->createdBy->id,
                'name' => $this->createdBy->name,
            ]),
            'updated_by' => $this->whenLoaded('updatedBy', fn (): ?array => $this->updatedBy === null ? null : [
                'id' => $this->updatedBy->id,
                'name' => $this->updatedBy->name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
