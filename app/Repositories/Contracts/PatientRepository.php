<?php

namespace App\Repositories\Contracts;

use App\Models\Patient;
use Illuminate\Support\Collection;

interface PatientRepository
{
    /** @return Collection<int, Patient> */
    public function search(string $query): Collection;

    public function find(int $id): Patient;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Patient;

    /** @param array<string, mixed> $attributes */
    public function update(Patient $patient, array $attributes): Patient;
}
