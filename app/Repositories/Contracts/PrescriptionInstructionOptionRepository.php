<?php

namespace App\Repositories\Contracts;

use App\Models\PrescriptionInstructionOption;
use Illuminate\Support\Collection;

interface PrescriptionInstructionOptionRepository
{
    /** @return Collection<int, PrescriptionInstructionOption> */
    public function all(): Collection;

    public function findById(int $id): PrescriptionInstructionOption;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): PrescriptionInstructionOption;

    /** @param array<string, mixed> $attributes */
    public function update(PrescriptionInstructionOption $option, array $attributes): PrescriptionInstructionOption;

    public function delete(PrescriptionInstructionOption $option): void;
}
