<?php

namespace App\Services;

use App\Models\Patient;
use App\Repositories\Contracts\PatientRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PatientService
{
    public function __construct(private PatientRepository $repository) {}

    /** @return Collection<int, Patient> */
    public function search(string $query): Collection
    {
        $query = trim($query);

        return mb_strlen($query) < 2 ? collect() : $this->repository->search($query);
    }

    public function getPatient(int $id): Patient
    {
        return $this->repository->find($id);
    }

    /** @param array<string, mixed> $data */
    public function createPatient(array $data, int $userId): Patient
    {
        return DB::transaction(function () use ($data, $userId): Patient {
            $patient = $this->repository->create([
                ...$data,
                'patient_code' => 'TMP-'.substr(str_replace('-', '', (string) Str::uuid()), 0, 24),
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            return $this->repository->update($patient, [
                'patient_code' => 'PT-'.str_pad((string) $patient->id, 6, '0', STR_PAD_LEFT),
            ]);
        });
    }
}
