<?php

namespace App\Repositories;

use App\Models\Investigation;
use App\Repositories\Contracts\InvestigationRepository;
use Illuminate\Support\Collection;

class EloquentInvestigationRepository implements InvestigationRepository
{
    /**
     * @return Collection<int, Investigation>
     */
    public function all(): Collection
    {
        return Investigation::query()
            ->withCount('receiptItems')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): Investigation
    {
        return Investigation::query()
            ->withCount('receiptItems')
            ->findOrFail($id);
    }

    /**
     * @param  array{name: string, price: numeric-string|float|int}  $attributes
     */
    public function create(array $attributes): Investigation
    {
        return Investigation::query()->create($attributes);
    }

    /**
     * @param  array{name: string, price: numeric-string|float|int}  $attributes
     */
    public function update(Investigation $investigation, array $attributes): Investigation
    {
        $investigation->fill($attributes)->save();

        return $investigation;
    }

    public function hasReceiptItems(Investigation $investigation): bool
    {
        return $investigation->receiptItems()->exists();
    }

    public function delete(Investigation $investigation): void
    {
        $investigation->delete();
    }
}
