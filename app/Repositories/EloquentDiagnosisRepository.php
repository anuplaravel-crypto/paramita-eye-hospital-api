<?php

namespace App\Repositories;

use App\Models\Diagnosis;
use App\Repositories\Contracts\DiagnosisRepository;
use Illuminate\Support\Collection;

class EloquentDiagnosisRepository implements DiagnosisRepository
{
    /** @return Collection<int, Diagnosis> */
    public function all(): Collection
    {
        return Diagnosis::query()->orderBy('category')->orderBy('sort_order')->orderBy('name')->get();
    }

    public function findById(int $id): Diagnosis
    {
        return Diagnosis::query()->findOrFail($id);
    }

    /** @param array{category: string, name: string, description?: ?string, sort_order?: int, is_active?: bool, created_by?: ?int} $attributes */
    public function create(array $attributes): Diagnosis
    {
        return Diagnosis::query()->create($attributes);
    }

    /** @param array{category?: string, name?: string, description?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function update(Diagnosis $diagnosis, array $attributes): Diagnosis
    {
        $diagnosis->fill($attributes)->save();

        return $diagnosis;
    }

    public function delete(Diagnosis $diagnosis): void
    {
        $diagnosis->delete();
    }
}
