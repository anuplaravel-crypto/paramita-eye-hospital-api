<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Investigation;
use App\Models\InvestigationOrder;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DoctorClinicalRecordService
{
    /** @param array<string, mixed> $data */
    public function saveConsultation(int $serialNumber, int $doctorId, array $data): Appointment
    {
        return DB::transaction(function () use ($serialNumber, $doctorId, $data): Appointment {
            $appointment = $this->lockDoctorAppointment($serialNumber, $doctorId);
            $consultation = $this->consultationFor($appointment, $doctorId);
            $consultation->fill($data);
            $consultation->status = 'in_progress';
            $consultation->save();
            $this->markAppointmentInProgress($appointment, $doctorId);

            return $appointment->fresh();
        });
    }

    /** @param array<string, mixed> $data */
    public function savePrescription(int $serialNumber, int $doctorId, array $data): Appointment
    {
        return DB::transaction(function () use ($serialNumber, $doctorId, $data): Appointment {
            $appointment = $this->lockDoctorAppointment($serialNumber, $doctorId);
            $consultation = $this->consultationFor($appointment, $doctorId);
            $this->applyConsultationFields($consultation, $data['consultation'] ?? []);
            $prescription = $consultation->prescriptions()
                ->where('stage', $data['stage'])
                ->latest('id')
                ->first();

            if ($prescription === null) {
                $prescription = new Prescription([
                    'stage' => $data['stage'],
                    'status' => 'draft',
                    'created_by' => $doctorId,
                ]);
                $consultation->prescriptions()->save($prescription);
            } else {
                $prescription->status = 'draft';
                $prescription->save();
            }

            if (array_key_exists('notes', $data)) {
                $prescription->notes = $data['notes'];
                $prescription->save();
            }

            $this->syncPrescriptionItems($prescription, $data['items'], $doctorId);
            $consultation->status = 'in_progress';
            $consultation->save();
            $this->markAppointmentInProgress($appointment, $doctorId);

            return $appointment->fresh();
        });
    }

    /** @param array<string, mixed> $data */
    public function saveInvestigationOrder(int $serialNumber, int $doctorId, array $data): Appointment
    {
        return DB::transaction(function () use ($serialNumber, $doctorId, $data): Appointment {
            $appointment = $this->lockDoctorAppointment($serialNumber, $doctorId);
            $consultation = $this->consultationFor($appointment, $doctorId);
            $this->applyConsultationFields($consultation, $data['consultation'] ?? []);

            foreach (['follow_up_plan', 'follow_up_note', 'operation_procedure', 'operation_eye_side'] as $field) {
                if (array_key_exists($field, $data)) {
                    $consultation->{$field} = $data[$field];
                }
            }
            $consultation->status = 'in_progress';
            $consultation->save();

            $order = $consultation->investigationOrders()
                ->where('status', 'open')
                ->whereDoesntHave('items.receiptItem')
                ->latest('id')
                ->first();
            $items = $data['items'];
            if ($order === null && count($items) > 0) {
                $order = $consultation->investigationOrders()->create([
                    'ordered_at' => now(),
                    'status' => 'open',
                    'created_by' => $doctorId,
                ]);
            }

            if ($order !== null) {
                $this->syncInvestigationItems($order, $items, $doctorId);
                $hasPendingItems = $order->items()->where('status', 'pending')->exists();
                if (! $hasPendingItems) {
                    $order->status = 'cancelled';
                    $order->save();
                }
            }

            $this->markAppointmentInProgress($appointment, $doctorId);

            return $appointment->fresh();
        });
    }

    private function lockDoctorAppointment(int $serialNumber, int $doctorId): Appointment
    {
        return Appointment::query()
            ->where('doctor_id', $doctorId)
            ->whereKey($serialNumber)
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function consultationFor(Appointment $appointment, int $doctorId): Consultation
    {
        $consultation = Consultation::query()->firstOrNew([
            'appointment_serial_number' => $appointment->serial_number,
        ]);

        if (! $consultation->exists) {
            $consultation->doctor_id = $doctorId;
            $consultation->created_by = $doctorId;
            $consultation->started_at = now();
            $consultation->status = 'in_progress';
            $consultation->save();
        }

        return $consultation;
    }

    /** @param array<string, mixed> $fields */
    private function applyConsultationFields(Consultation $consultation, array $fields): void
    {
        $consultation->fill($fields);
        $consultation->status = 'in_progress';
        $consultation->save();
    }

    private function markAppointmentInProgress(Appointment $appointment, int $doctorId): void
    {
        if ($appointment->status === 'waiting') {
            $appointment->status = 'in_progress';
            $appointment->prescription_started_at ??= now();
            $appointment->updated_by = $doctorId;
            $appointment->save();
        }
    }

    /** @param list<array<string, mixed>> $items */
    private function syncPrescriptionItems(Prescription $prescription, array $items, int $doctorId): void
    {
        $activeItems = $prescription->items()->get()->keyBy('id');
        $keptIds = [];

        foreach ($items as $index => $itemData) {
            $medicine = Medicine::query()->where('is_active', true)->find($itemData['medicine_id']);
            if ($medicine === null) {
                throw ValidationException::withMessages([
                    "items.{$index}.medicine_id" => 'The selected medicine is not active.',
                ]);
            }

            $item = null;
            $isNewItem = empty($itemData['id']);
            if (! empty($itemData['id'])) {
                $item = $activeItems->get((int) $itemData['id']);
                if ($item === null) {
                    throw ValidationException::withMessages([
                        "items.{$index}.id" => 'The prescription item does not belong to this active prescription.',
                    ]);
                }
            } else {
                $item = new PrescriptionItem;
            }

            $item->fill([
                'medicine_id' => $medicine->id,
                'medicine_name' => $medicine->name,
                'strength' => $itemData['strength'] ?? $medicine->strength,
                'dosage_form_id' => $medicine->dosage_form_id,
                'route' => $itemData['route'] ?? $medicine->route,
                'dose' => $itemData['dose'] ?? null,
                'frequency' => $itemData['frequency'] ?? null,
                'duration' => $itemData['duration'] ?? null,
                'meal_timing' => $itemData['meal_timing'] ?? null,
                'quantity' => $itemData['quantity'] ?? null,
                'eye_side' => $itemData['eye_side'] ?? null,
                'instructions' => $itemData['instructions'] ?? null,
                'advice' => array_key_exists('advice', $itemData) ? $itemData['advice'] : $item->advice,
                'next_visit' => array_key_exists('next_visit', $itemData) ? $itemData['next_visit'] : $item->next_visit,
                'sort_order' => $index,
                'status' => 'active',
                'cancelled_at' => null,
                'cancelled_by_user_id' => null,
                'cancellation_reason' => null,
            ]);
            if ($isNewItem) {
                $prescription->items()->save($item);
            } else {
                $item->save();
            }
            $keptIds[] = $item->id;
        }

        $prescription->items()
            ->where('status', 'active')
            ->whereNotIn('id', $keptIds)
            ->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by_user_id' => $doctorId,
                'cancellation_reason' => 'Removed from the saved prescription by the doctor.',
                'updated_at' => now(),
            ]);
    }

    /** @param list<array<string, mixed>> $items */
    private function syncInvestigationItems(InvestigationOrder $order, array $items, int $doctorId): void
    {
        $activeItems = $order->items()->where('status', 'pending')->get()->keyBy('investigation_id');
        $keptIds = [];

        foreach ($items as $index => $itemData) {
            $investigation = Investigation::query()->find($itemData['investigation_id']);
            if ($investigation === null) {
                throw ValidationException::withMessages([
                    "items.{$index}.investigation_id" => 'The selected investigation could not be found.',
                ]);
            }

            $discount = (float) ($itemData['doctor_discount'] ?? 0);
            if ($discount > (float) $investigation->price) {
                throw ValidationException::withMessages([
                    "items.{$index}.doctor_discount" => 'Discount cannot exceed the investigation fee.',
                ]);
            }

            $item = $activeItems->get($investigation->id);
            if ($item === null) {
                $item = $order->items()->make();
                $item->investigation_id = $investigation->id;
            }

            $item->price = $investigation->price;
            $item->doctor_discount = $discount;
            $item->status = 'pending';
            $item->cancelled_at = null;
            $item->cancelled_by_user_id = null;
            $item->cancellation_reason = null;
            $item->save();
            $keptIds[] = $item->id;
        }

        $order->items()
            ->where('status', 'pending')
            ->whereNotIn('id', $keptIds)
            ->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by_user_id' => $doctorId,
                'cancellation_reason' => 'Removed from the investigation order by the doctor.',
                'updated_at' => now(),
            ]);
    }
}
