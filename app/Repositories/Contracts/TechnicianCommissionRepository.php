<?php

namespace App\Repositories\Contracts;

use App\Models\TechnicianCommission;
use Illuminate\Support\Collection;

interface TechnicianCommissionRepository
{
    /** @return Collection<int, TechnicianCommission> */
    public function all(): Collection;

    /** @param array<string, mixed> $attributes
     * @return Collection<int, TechnicianCommission>
     */
    public function markPendingForReceiptPaid(int $receiptId, array $attributes): Collection;

    public function hasPaidForReceipt(int $receiptId): bool;
}
