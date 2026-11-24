<?php

namespace App\Repositories\Contracts;

use App\Models\Medicine;
use Illuminate\Support\Collection;

interface MedicineRepository
{
    /** @return Collection<int, Medicine> */
    public function all(?string $search = null, ?bool $isActive = null): Collection;

    public function findById(int $id): Medicine;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Medicine;

    /** @param array<string, mixed> $attributes */
    public function update(Medicine $medicine, array $attributes): Medicine;

    public function delete(Medicine $medicine): void;
}
