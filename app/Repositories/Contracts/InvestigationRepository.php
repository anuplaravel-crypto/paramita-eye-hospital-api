<?php

namespace App\Repositories\Contracts;

use App\Models\Investigation;
use Illuminate\Support\Collection;

interface InvestigationRepository
{
    /**
     * @return Collection<int, Investigation>
     */
    public function all(): Collection;

    public function findById(int $id): Investigation;

    /**
     * @param  array{name: string, price: numeric-string|float|int}  $attributes
     */
    public function create(array $attributes): Investigation;

    /**
     * @param  array{name: string, price: numeric-string|float|int}  $attributes
     */
    public function update(Investigation $investigation, array $attributes): Investigation;

    public function hasReceiptItems(Investigation $investigation): bool;

    public function delete(Investigation $investigation): void;
}
