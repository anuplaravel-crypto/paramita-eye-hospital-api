<?php

namespace App\Services;

use App\Models\Medicine;
use App\Repositories\Contracts\MedicineRepository;
use Illuminate\Support\Collection;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class MedicineService
{
    public function __construct(private MedicineRepository $medicineRepository) {}

    /** @return Collection<int, Medicine> */
    public function getMedicines(?string $search = null, ?bool $isActive = null): Collection
    {
        return $this->medicineRepository->all($search, $isActive);
    }

    public function getMedicine(int $id): Medicine
    {
        return $this->medicineRepository->findById($id);
    }

    /** @param array<string, mixed> $data */
    public function createMedicine(array $data): Medicine
    {
        $medicine = $this->medicineRepository->create($data);

        return $this->medicineRepository->findById($medicine->id);
    }

    /** @param array<string, mixed> $data */
    public function updateMedicine(int $id, array $data): Medicine
    {
        $medicine = $this->medicineRepository->findById($id);
        $this->medicineRepository->update($medicine, $data);

        return $this->medicineRepository->findById($id);
    }

    public function deactivateMedicine(int $id): void
    {
        $this->updateMedicine($id, ['is_active' => false]);
    }

    public function deleteMedicine(int $id): void
    {
        $medicine = $this->medicineRepository->findById($id);

        if ($medicine->prescriptionItems()->exists()) {
            throw new ConflictHttpException('This medicine has prescription history and cannot be deleted. Deactivate it instead.');
        }

        $this->medicineRepository->delete($medicine);
    }
}
