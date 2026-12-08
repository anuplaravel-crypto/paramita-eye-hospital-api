<?php

namespace App\Repositories\Contracts;

use App\Models\Diagnosis;
use Illuminate\Support\Collection;

interface DiagnosisRepository
{
    /** @return Collection<int, Diagnosis> */
    public function all(): Collection;

    public function findById(int $id): Diagnosis;

    /** @param array{category: string, name: string, description?: ?string, sort_order?: int, is_active?: bool, created_by?: ?int} $attributes */
    public function create(array $attributes): Diagnosis;

    /** @param array{category?: string, name?: string, description?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function update(Diagnosis $diagnosis, array $attributes): Diagnosis;

    public function delete(Diagnosis $diagnosis): void;
}
