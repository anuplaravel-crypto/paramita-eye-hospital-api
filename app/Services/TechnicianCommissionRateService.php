<?php

namespace App\Services;

use App\Models\TechnicianCommissionRate;
use App\Repositories\Contracts\TechnicianCommissionRateRepository;
use Illuminate\Support\Collection;

class TechnicianCommissionRateService
{
    public function __construct(private TechnicianCommissionRateRepository $rateRepository) {}

    /** @return Collection<int, TechnicianCommissionRate> */
    public function getRates(): Collection
    {
        return $this->rateRepository->all();
    }

    public function getRate(int $id): TechnicianCommissionRate
    {
        return $this->rateRepository->findById($id);
    }

    /** @param array<string, mixed> $data */
    public function createRate(array $data): TechnicianCommissionRate
    {
        return $this->rateRepository->create($data);
    }

    /** @param array<string, mixed> $data */
    public function updateRate(int $id, array $data): TechnicianCommissionRate
    {
        return $this->rateRepository->update($this->rateRepository->findById($id), $data);
    }

    public function deleteRate(int $id): void
    {
        $this->rateRepository->delete($this->rateRepository->findById($id));
    }
}
