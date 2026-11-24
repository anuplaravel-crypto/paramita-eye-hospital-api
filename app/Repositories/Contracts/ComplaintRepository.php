<?php

namespace App\Repositories\Contracts;

use App\Models\Complaint;
use Illuminate\Support\Collection;

interface ComplaintRepository
{
    /** @return Collection<int, Complaint> */
    public function all(): Collection;

    public function findById(int $id): Complaint;

    /** @param array{name: string, description?: ?string, sort_order?: int, is_active?: bool, created_by?: ?int} $attributes */
    public function create(array $attributes): Complaint;

    /** @param array{name?: string, description?: ?string, sort_order?: int, is_active?: bool} $attributes */
    public function update(Complaint $complaint, array $attributes): Complaint;

    public function delete(Complaint $complaint): void;
}
