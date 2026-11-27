<?php

namespace App\Repositories;

use App\Models\Patient;
use App\Repositories\Contracts\PatientRepository;
use Illuminate\Support\Collection;

class EloquentPatientRepository implements PatientRepository
{
    /** @return Collection<int, Patient> */
    public function search(string $query): Collection
    {
        return Patient::query()
            ->where(function ($patients) use ($query): void {
                $patients->where('patient_code', 'like', '%'.$query.'%')
                    ->orWhere('name', 'like', '%'.$query.'%')
                    ->orWhere('phone', 'like', '%'.$query.'%');
            })
            ->orderBy('name')
            ->limit(10)
            ->get();
    }

    public function find(int $id): Patient
    {
        return Patient::query()->findOrFail($id);
    }

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Patient
    {
        return Patient::query()->create($attributes);
    }

    /** @param array<string, mixed> $attributes */
    public function update(Patient $patient, array $attributes): Patient
    {
        $patient->fill($attributes)->save();

        return $patient->refresh();
    }
}
