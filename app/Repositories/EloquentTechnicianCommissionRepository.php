<?php

namespace App\Repositories;

use App\Models\TechnicianCommission;
use App\Repositories\Contracts\TechnicianCommissionRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentTechnicianCommissionRepository implements TechnicianCommissionRepository
{
    /** @return Collection<int, TechnicianCommission> */
    public function all(): Collection
    {
        return $this->commissionQuery()->orderByDesc('id')->get();
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return Collection<int, TechnicianCommission>
     */
    public function markPendingForReceiptPaid(int $receiptId, array $attributes): Collection
    {
        return DB::transaction(function () use ($receiptId, $attributes): Collection {
            $pendingCommissions = TechnicianCommission::query()
                ->where('status', 'pending')
                ->where('commission_amount', '>', 0)
                ->whereHas('receiptItem', function ($query) use ($receiptId): void {
                    $query->where('investigation_receipt_id', $receiptId);
                })
                ->lockForUpdate()
                ->get();

            foreach ($pendingCommissions as $commission) {
                $commission->fill($attributes)->save();
            }

            if ($pendingCommissions->isEmpty()) {
                return collect();
            }

            return $this->commissionQuery()
                ->whereIn('id', $pendingCommissions->modelKeys())
                ->orderBy('id')
                ->get();
        });
    }

    public function hasPaidForReceipt(int $receiptId): bool
    {
        return TechnicianCommission::query()
            ->where('status', 'paid')
            ->whereHas('receiptItem', function ($query) use ($receiptId): void {
                $query->where('investigation_receipt_id', $receiptId);
            })
            ->exists();
    }

    /** @return Builder<TechnicianCommission> */
    private function commissionQuery(): Builder
    {
        return TechnicianCommission::query()->with([
            'receiptItem.receipt:id,receipt_date,receipt_number,patient_name,contact_number,doctor_name',
            'receiptItem.investigation:id,name',
            'technician:id,name',
            'investigation:id,name',
            'paidBy:id,name',
        ]);
    }
}
