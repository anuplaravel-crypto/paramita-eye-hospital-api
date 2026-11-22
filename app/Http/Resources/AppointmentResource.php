<?php

namespace App\Http\Resources;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /** @mixin Appointment */
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'serial_number' => $this->serial_number,
            'date' => $this->date?->format('Y-m-d'),
            'name' => $this->name,
            'age' => $this->age,
            'gender' => $this->gender,
            'phone' => $this->phone,
            'doctor_id' => $this->doctor_id,
            'doctor_name' => $this->whenLoaded('doctor', fn (): ?string => $this->doctor?->name),
            'status' => $this->status,
            'prescription_started_at' => $this->prescription_started_at?->toIso8601String(),
            'consultation' => $this->whenLoaded('consultation', function (): ?array {
                $consultation = $this->consultation;

                if ($consultation === null) {
                    return null;
                }

                return [
                    'id' => $consultation->id,
                    'chief_complaint' => $consultation->chief_complaint,
                    'affected_eye' => $consultation->affected_eye,
                    'visual_acuity' => $consultation->visual_acuity,
                    'examination_findings' => $consultation->examination_findings,
                    'assessment' => $consultation->assessment,
                    'notes' => $consultation->notes,
                    'follow_up_plan' => $consultation->follow_up_plan,
                    'follow_up_note' => $consultation->follow_up_note,
                    'operation_procedure' => $consultation->operation_procedure,
                    'operation_eye_side' => $consultation->operation_eye_side,
                    'prescriptions' => $consultation->prescriptions->map(fn ($prescription): array => [
                        'id' => $prescription->id,
                        'stage' => $prescription->stage,
                        'status' => $prescription->status,
                        'notes' => $prescription->notes,
                        'items' => $prescription->items->map(fn ($item): array => [
                            'id' => $item->id,
                            'medicine_id' => $item->medicine_id,
                            'medicine_name' => $item->medicine_name,
                            'strength' => $item->strength,
                            'dosage_form' => $item->dosage_form,
                            'route' => $item->route,
                            'dose' => $item->dose,
                            'frequency' => $item->frequency,
                            'duration' => $item->duration,
                            'meal_timing' => $item->meal_timing,
                            'quantity' => $item->quantity,
                            'eye_side' => $item->eye_side,
                            'instructions' => $item->instructions,
                            'sort_order' => $item->sort_order,
                        ])->values(),
                    ])->values(),
                    'investigation_orders' => $consultation->investigationOrders->map(fn ($order): array => [
                        'id' => $order->id,
                        'ordered_at' => $order->ordered_at?->toIso8601String(),
                        'valid_until' => $order->valid_until?->format('Y-m-d'),
                        'status' => $order->status,
                        'notes' => $order->notes,
                        'items' => $order->items->filter(fn ($item): bool => $item->status === 'pending' && $item->receiptItem === null)->map(fn ($item): array => [
                            'id' => $item->id,
                            'investigation_id' => $item->investigation_id,
                            'name' => $item->investigation?->name,
                            'price' => $item->price,
                            'doctor_discount' => $item->doctor_discount,
                            'status' => $item->status,
                            'is_paid' => $item->receiptItem !== null,
                        ])->values(),
                    ])->values(),
                ];
            }),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
