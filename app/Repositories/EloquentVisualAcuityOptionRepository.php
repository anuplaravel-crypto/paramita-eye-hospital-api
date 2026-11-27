<?php

namespace App\Repositories;

use App\Models\VisualAcuityOption;
use App\Repositories\Contracts\VisualAcuityOptionRepository;
use Illuminate\Support\Collection;

class EloquentVisualAcuityOptionRepository implements VisualAcuityOptionRepository
{
    /** @return Collection<int, VisualAcuityOption> */
    public function all(bool $activeOnly = false): Collection
    {
        return VisualAcuityOption::query()
            ->when($activeOnly, fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findById(int $id): VisualAcuityOption
    {
        return VisualAcuityOption::query()->findOrFail($id);
    }

    /** @param array{right_eye?: ?string, left_eye?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function create(array $attributes): VisualAcuityOption
    {
        return VisualAcuityOption::query()->create($attributes);
    }

    /** @param array{right_eye?: ?string, left_eye?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function update(VisualAcuityOption $option, array $attributes): VisualAcuityOption
    {
        $option->fill($attributes)->save();

        return $option;
    }

    public function delete(VisualAcuityOption $option): void
    {
        $option->delete();
    }
}
