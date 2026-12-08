<?php

namespace App\Services;

use App\Models\Diagnosis;
use App\Repositories\Contracts\DiagnosisRepository;
use Illuminate\Support\Collection;

class DiagnosisService
{
    public function __construct(private DiagnosisRepository $repository) {}

    /** @return Collection<int, Diagnosis> */
    public function getDiagnoses(): Collection
    {
        return $this->repository->all();
    }

    public function getDiagnosis(int $id): Diagnosis
    {
        return $this->repository->findById($id);
    }

    /** @param array{category: string, name: string, description?: ?string, sort_order?: int, is_active?: bool, created_by?: ?int} $data */
    public function createDiagnosis(array $data): Diagnosis
    {
        return $this->repository->create($data);
    }

    /** @param array{category: string, name: string, description?: ?string, sort_order?: int, is_active?: bool} $data */
    public function updateDiagnosis(int $id, array $data): Diagnosis
    {
        return $this->repository->update($this->repository->findById($id), $data);
    }

    public function deleteDiagnosis(int $id): void
    {
        $this->repository->delete($this->repository->findById($id));
    }
}
