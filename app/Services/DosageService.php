<?php

namespace App\Services;

use App\Models\Dosage;
use App\Repositories\Contracts\DosageRepository;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class DosageService
{
    public function __construct(private DosageRepository $dosageRepository) {}

    /** @return Collection<int, Dosage> */
    public function getDosages(): Collection
    {
        return $this->dosageRepository->all();
    }

    public function getDosage(int $id): Dosage
    {
        return $this->dosageRepository->findById($id);
    }

    /** @param array{name: string, sort_order?: int, is_active?: bool} $data */
    public function createDosage(array $data): Dosage
    {
        $dosage = $this->dosageRepository->create($data);

        return $this->dosageRepository->findById($dosage->id);
    }

    /** @param array{name?: string, sort_order?: int, is_active?: bool} $data */
    public function updateDosage(int $id, array $data): Dosage
    {
        $dosage = $this->dosageRepository->findById($id);

        if (
            isset($data['name'])
            && $data['name'] !== $dosage->name
            && $dosage->medicines_count > 0
        ) {
            throw ValidationException::withMessages([
                'name' => 'This dosage form is assigned to medicines. Add a new form instead of renaming it.',
            ]);
        }

        $this->dosageRepository->update($dosage, $data);

        return $this->dosageRepository->findById($id);
    }

    public function deleteDosage(int $id): void
    {
        $dosage = $this->dosageRepository->findById($id);

        if ($dosage->medicines_count > 0) {
            throw ValidationException::withMessages([
                'dosage' => 'This dosage form is assigned to medicines and cannot be deleted.',
            ]);
        }

        $this->dosageRepository->delete($dosage);
    }
}
