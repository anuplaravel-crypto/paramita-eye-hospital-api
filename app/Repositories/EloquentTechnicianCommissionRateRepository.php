<?php

namespace App\Repositories;

use App\Models\TechnicianCommissionRate;
use App\Repositories\Contracts\TechnicianCommissionRateRepository;
use Illuminate\Support\Collection;

class EloquentTechnicianCommissionRateRepository implements TechnicianCommissionRateRepository
{
    /** @return Collection<int, TechnicianCommissionRate> */
    public function all(): Collection
    {
        return TechnicianCommissionRate::query()
            ->with('investigation:id,name')
            ->withCount('commissions')
            ->orderBy('investigation_id')
            ->get();
    }

    public function findById(int $id): TechnicianCommissionRate
    {
        return TechnicianCommissionRate::query()->with('investigation:id,name')->findOrFail($id);
    }

    public function create(array $attributes): TechnicianCommissionRate
    {
        $rate = TechnicianCommissionRate::query()->create($attributes);

        return $this->findById($rate->id);
    }

    public function update(TechnicianCommissionRate $rate, array $attributes): TechnicianCommissionRate
    {
        $rate->fill($attributes)->save();

        return $this->findById($rate->id);
    }

    public function delete(TechnicianCommissionRate $rate): void
    {
        $rate->delete();
    }

    public function activeForInvestigations(array $investigationIds): Collection
    {
        if ($investigationIds === []) {
            return collect();
        }

        return TechnicianCommissionRate::query()
            ->where('is_active', true)
            ->whereIn('investigation_id', $investigationIds)
            ->get()
            ->keyBy('investigation_id');
    }
}
