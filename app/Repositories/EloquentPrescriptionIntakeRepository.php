<?php

namespace App\Repositories;

use App\Models\Patient;
use App\Models\PrescriptionIntake;
use App\Repositories\Contracts\PrescriptionIntakeRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentPrescriptionIntakeRepository implements PrescriptionIntakeRepository
{
    public function paginate(?string $search): LengthAwarePaginator
    {
        return PrescriptionIntake::query()
            ->with(['patient', 'createdBy:id,name', 'updatedBy:id,name'])
            ->when($search !== null && $search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('patient_name', 'like', '%'.$search.'%')
                        ->orWhere('patient_phone', 'like', '%'.$search.'%')
                        ->orWhere('id', ctype_digit($search) ? (int) $search : -1);
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25);
    }

    public function paginatePatients(?string $search, int $perPage): LengthAwarePaginator
    {
        return Patient::query()
            ->when($search !== null && $search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%')
                        ->orWhere('id', ctype_digit($search) ? (int) $search : -1);
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function findIntake(int $id): PrescriptionIntake
    {
        return PrescriptionIntake::query()
            ->with(['patient', 'createdBy:id,name', 'updatedBy:id,name'])
            ->findOrFail($id);
    }

    /** @return Collection<int, Patient> */
    public function searchPatients(string $search): Collection
    {
        return Patient::query()
            ->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            })
            ->orderBy('name')
            ->limit(8)
            ->get();
    }

    public function findPatient(int $id): Patient
    {
        return Patient::query()->findOrFail($id);
    }

    /** @param array<string, mixed> $attributes */
    public function createPatient(array $attributes): Patient
    {
        return Patient::query()->create($attributes);
    }

    /** @param array<string, mixed> $attributes */
    public function updatePatient(Patient $patient, array $attributes): Patient
    {
        $patient->fill($attributes)->save();

        return $patient->refresh();
    }

    public function createIntake(Patient $patient, int $userId): PrescriptionIntake
    {
        $intake = PrescriptionIntake::query()->create([
            ...$this->patientSnapshot($patient),
            'patient_id' => $patient->id,
            'status' => 'draft',
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);

        return $this->findIntake($intake->id);
    }

    public function updateIntake(PrescriptionIntake $intake, Patient $patient, int $userId): PrescriptionIntake
    {
        $intake->fill([
            ...$this->patientSnapshot($patient),
            'patient_id' => $patient->id,
            'updated_by' => $userId,
        ])->save();

        return $this->findIntake($intake->id);
    }

    public function deleteIntake(PrescriptionIntake $intake): void
    {
        $intake->delete();
    }

    /** @return array{patient_name: string, patient_age: int, patient_gender: string, patient_phone: string} */
    private function patientSnapshot(Patient $patient): array
    {
        return [
            'patient_name' => $patient->name,
            'patient_age' => $patient->age,
            'patient_gender' => $patient->gender,
            'patient_phone' => $patient->phone,
        ];
    }
}
