<?php

namespace App\Repositories;

use App\Models\Complaint;
use App\Repositories\Contracts\ComplaintRepository;
use Illuminate\Support\Collection;

class EloquentComplaintRepository implements ComplaintRepository
{
    /** @return Collection<int, Complaint> */
    public function all(): Collection
    {
        return Complaint::query()->orderBy('sort_order')->orderBy('name')->get();
    }

    public function findById(int $id): Complaint
    {
        return Complaint::query()->findOrFail($id);
    }

    /** @param array{name: string, description?: ?string, sort_order?: int, is_active?: bool, created_by?: ?int} $attributes */
    public function create(array $attributes): Complaint
    {
        return Complaint::query()->create($attributes);
    }

    /** @param array{name?: string, description?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function update(Complaint $complaint, array $attributes): Complaint
    {
        $complaint->fill($attributes)->save();

        return $complaint;
    }

    public function delete(Complaint $complaint): void
    {
        $complaint->delete();
    }
}
