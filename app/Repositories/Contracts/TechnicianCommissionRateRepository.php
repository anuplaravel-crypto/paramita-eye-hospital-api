<?php

namespace App\Repositories\Contracts;

use App\Models\TechnicianCommissionRate;
use Illuminate\Support\Collection;

interface TechnicianCommissionRateRepository
{
    /** @return Collection<int, TechnicianCommissionRate> */
    public function all(): Collection;

    public function findById(int $id): TechnicianCommissionRate;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): TechnicianCommissionRate;

    /** @param array<string, mixed> $attributes */
    public function update(TechnicianCommissionRate $rate, array $attributes): TechnicianCommissionRate;

    public function delete(TechnicianCommissionRate $rate): void;

    /** @param list<int> $investigationIds @return Collection<int, TechnicianCommissionRate> */
    public function activeForInvestigations(array $investigationIds): Collection;
}
