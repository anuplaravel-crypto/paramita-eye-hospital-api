<?php

namespace App\Repositories\Contracts;

use App\Models\Patient;
use App\Models\PrescriptionIntake;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PrescriptionIntakeRepository
{
    public function paginate(?string $search): LengthAwarePaginator;

    public function paginatePatients(?string $search, int $perPage): LengthAwarePaginator;

    public function findIntake(int $id): PrescriptionIntake;

    /** @return Collection<int, Patient> */
    public function searchPatients(string $search): Collection;

    public function findPatient(int $id): Patient;

    /** @param array<string, mixed> $attributes */
    public function createPatient(array $attributes): Patient;

    /** @param array<string, mixed> $attributes */
    public function updatePatient(Patient $patient, array $attributes): Patient;

    public function createIntake(Patient $patient, int $userId): PrescriptionIntake;

    public function updateIntake(PrescriptionIntake $intake, Patient $patient, int $userId): PrescriptionIntake;

    public function deleteIntake(PrescriptionIntake $intake): void;
}
