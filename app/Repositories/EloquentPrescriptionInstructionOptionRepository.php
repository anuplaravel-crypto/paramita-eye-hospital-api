<?php

namespace App\Repositories;

use App\Models\PrescriptionInstructionOption;
use App\Repositories\Contracts\PrescriptionInstructionOptionRepository;
use Illuminate\Support\Collection;

class EloquentPrescriptionInstructionOptionRepository implements PrescriptionInstructionOptionRepository
{
    /** @return Collection<int, PrescriptionInstructionOption> */
    public function all(): Collection
    {
        return PrescriptionInstructionOption::query()
            ->with('dosageForm:id,name')
            ->orderBy('sort_order')
            ->orderBy('dosage_form_id')
            ->orderBy('dose')
            ->get();
    }

    public function findById(int $id): PrescriptionInstructionOption
    {
        return PrescriptionInstructionOption::query()
            ->with('dosageForm:id,name')
            ->findOrFail($id);
    }

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): PrescriptionInstructionOption
    {
        return PrescriptionInstructionOption::query()->create($attributes);
    }

    /** @param array<string, mixed> $attributes */
    public function update(
        PrescriptionInstructionOption $option,
        array $attributes
    ): PrescriptionInstructionOption {
        $option->fill($attributes)->save();

        return $option;
    }

    public function delete(PrescriptionInstructionOption $option): void
    {
        $option->delete();
    }
}
