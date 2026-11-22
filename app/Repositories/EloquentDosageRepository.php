<?php

namespace App\Repositories;

use App\Models\Dosage;
use App\Repositories\Contracts\DosageRepository;
use Illuminate\Support\Collection;

class EloquentDosageRepository implements DosageRepository
{
    /** @return Collection<int, Dosage> */
    public function all(): Collection
    {
        return Dosage::query()
            ->withCount('medicines')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): Dosage
    {
        return Dosage::query()->withCount('medicines')->findOrFail($id);
    }

    /** @param array{name: string, sort_order?: int, is_active?: bool} $attributes */
    public function create(array $attributes): Dosage
    {
        return Dosage::query()->create($attributes);
    }

    /** @param array{name?: string, sort_order?: int, is_active?: bool} $attributes */
    public function update(Dosage $dosage, array $attributes): Dosage
    {
        $dosage->fill($attributes)->save();

        return $dosage;
    }

    public function delete(Dosage $dosage): void
    {
        $dosage->delete();
    }
}
