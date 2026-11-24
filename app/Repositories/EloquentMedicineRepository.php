<?php

namespace App\Repositories;

use App\Models\Dosage;
use App\Models\Medicine;
use App\Repositories\Contracts\MedicineRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EloquentMedicineRepository implements MedicineRepository
{
    /** @return Collection<int, Medicine> */
    public function all(?string $search = null, ?bool $isActive = null): Collection
    {
        return Medicine::query()
            ->with('dosageForm:id,name')
            ->withCount('prescriptionItems')
            ->when($isActive !== null, fn (Builder $query) => $query->where('is_active', $isActive))
            ->when($search !== null && trim($search) !== '', function (Builder $query) use ($search): void {
                $term = '%'.trim($search).'%';
                $query->where(function (Builder $searchQuery) use ($term): void {
                    $searchQuery
                        ->where('name', 'like', $term)
                        ->orWhere('generic_name', 'like', $term)
                        ->orWhere('brand_name', 'like', $term)
                        ->orWhere('strength', 'like', $term)
                        ->orWhereHas('dosageForm', fn (Builder $dosageQuery) => $dosageQuery->where('name', 'like', $term));
                });
            })
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): Medicine
    {
        return Medicine::query()->with('dosageForm:id,name')->withCount('prescriptionItems')->findOrFail($id);
    }

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Medicine
    {
        $this->mapDosageFormToId($attributes);

        return Medicine::query()->create($attributes);
    }

    /** @param array<string, mixed> $attributes */
    public function update(Medicine $medicine, array $attributes): Medicine
    {
        $this->mapDosageFormToId($attributes);
        $medicine->fill($attributes)->save();

        return $medicine;
    }

    public function delete(Medicine $medicine): void
    {
        $medicine->delete();
    }

    /** @param array<string, mixed> $attributes */
    private function mapDosageFormToId(array &$attributes): void
    {
        if (! array_key_exists('dosage_form', $attributes)) {
            return;
        }

        $attributes['dosage_form_id'] = Dosage::query()
            ->where('name', $attributes['dosage_form'])
            ->firstOrFail()
            ->id;
        unset($attributes['dosage_form']);
    }
}
