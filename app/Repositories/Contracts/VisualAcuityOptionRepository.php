<?php

namespace App\Repositories\Contracts;

use App\Models\VisualAcuityOption;
use Illuminate\Support\Collection;

interface VisualAcuityOptionRepository
{
    /** @return Collection<int, VisualAcuityOption> */
    public function all(bool $activeOnly = false): Collection;

    public function findById(int $id): VisualAcuityOption;

    /** @param array{right_eye?: ?string, left_eye?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function create(array $attributes): VisualAcuityOption;

    /** @param array{right_eye?: ?string, left_eye?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function update(VisualAcuityOption $option, array $attributes): VisualAcuityOption;

    public function delete(VisualAcuityOption $option): void;
}
