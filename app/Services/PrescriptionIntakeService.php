<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\PrescriptionIntake;
use App\Repositories\Contracts\PrescriptionIntakeRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PrescriptionIntakeService
{
    public function __construct(private PrescriptionIntakeRepository $repository) {}

    public function getIntakes(?string $search): LengthAwarePaginator
    {
        return $this->repository->paginate($search);
    }

    public function getPatients(?string $search, int $perPage): LengthAwarePaginator
    {
        return $this->repository->paginatePatients($search, $perPage);
    }

    public function getIntake(int $id): PrescriptionIntake
    {
        return $this->repository->findIntake($id);
    }

    /** @return Collection<int, Patient> */
    public function searchPatients(string $search): Collection
    {
        if (mb_strlen(trim($search)) < 2) {
            return collect();
        }

        return $this->repository->searchPatients(trim($search));
    }

    /** @param array<string, mixed> $data */
    public function createIntake(array $data, int $userId): PrescriptionIntake
    {
        return DB::transaction(function () use ($data, $userId): PrescriptionIntake {
            $patient = $this->resolvePatient($data, $userId);

            return $this->repository->createIntake($patient, $userId);
        });
    }

    /** @param array<string, mixed> $data */
    public function updateIntake(int $id, array $data, int $userId): PrescriptionIntake
    {
        return DB::transaction(function () use ($id, $data, $userId): PrescriptionIntake {
            $intake = $this->repository->findIntake($id);
            $patient = $this->resolvePatient($data, $userId);

            return $this->repository->updateIntake($intake, $patient, $userId);
        });
    }

    public function deleteIntake(int $id): void
    {
        $this->repository->deleteIntake($this->repository->findIntake($id));
    }

    /** @param array<string, mixed> $data */
    private function resolvePatient(array $data, int $userId): Patient
    {
        $patientAttributes = array_filter([
            'name' => $data['patient_name'] ?? null,
            'age' => $data['patient_age'] ?? null,
            'gender' => $data['patient_gender'] ?? null,
            'phone' => $data['patient_phone'] ?? null,
        ], static fn (mixed $value): bool => $value !== null);

        if (isset($data['patient_id'])) {
            $patient = $this->repository->findPatient((int) $data['patient_id']);
            if ($patientAttributes !== []) {
                $patient = $this->repository->updatePatient($patient, [
                    ...$patientAttributes,
                    'updated_by' => $userId,
                ]);
            }

            return $patient;
        }

        return $this->repository->createPatient([
            ...$patientAttributes,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);
    }
}
