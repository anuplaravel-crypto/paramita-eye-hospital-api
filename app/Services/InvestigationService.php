<?php

namespace App\Services;

use App\Models\Investigation;
use App\Repositories\Contracts\InvestigationRepository;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class InvestigationService
{
    public function __construct(private InvestigationRepository $investigationRepository) {}

    /**
     * @return Collection<int, Investigation>
     */
    public function getInvestigations(): Collection
    {
        return $this->investigationRepository->all();
    }

    public function getInvestigation(int $id): Investigation
    {
        return $this->investigationRepository->findById($id);
    }

    /**
     * @param  array{name: string, price: numeric-string|float|int}  $data
     */
    public function createInvestigation(array $data): Investigation
    {
        $investigation = $this->investigationRepository->create($data);

        return $this->investigationRepository->findById($investigation->id);
    }

    /**
     * @param  array{name: string, price: numeric-string|float|int}  $data
     */
    public function updateInvestigation(int $id, array $data): Investigation
    {
        $investigation = $this->investigationRepository->findById($id);
        $this->investigationRepository->update($investigation, $data);

        return $this->investigationRepository->findById($id);
    }

    public function deleteInvestigation(int $id): void
    {
        $investigation = $this->investigationRepository->findById($id);

        if ($this->investigationRepository->hasReceiptItems($investigation)) {
            throw ValidationException::withMessages([
                'investigation' => 'This investigation is used by receipts and cannot be deleted.',
            ]);
        }

        $this->investigationRepository->delete($investigation);
    }
}
