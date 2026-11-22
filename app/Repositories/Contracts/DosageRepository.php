<?php

namespace App\Repositories\Contracts;

use App\Models\Dosage;
use Illuminate\Support\Collection;

interface DosageRepository
{
    /** @return Collection<int, Dosage> */
    public function all(): Collection;

    public function findById(int $id): Dosage;

    /** @param array{name: string, sort_order?: int, is_active?: bool} $attributes */
    public function create(array $attributes): Dosage;

    /** @param array{name?: string, sort_order?: int, is_active?: bool} $attributes */
    public function update(Dosage $dosage, array $attributes): Dosage;

    public function delete(Dosage $dosage): void;
}
