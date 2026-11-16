<?php

namespace App\Repositories;

use App\Models\Investigation;
use App\Models\InvestigationReceipt;
use App\Models\User;
use App\Repositories\Contracts\InvestigationReceiptRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentInvestigationReceiptRepository implements InvestigationReceiptRepository
{
    /** @return Collection<int, InvestigationReceipt> */
    public function all(): Collection
    {
        return $this->receiptQuery()->orderByDesc('created_at')->orderByDesc('id')->get();
    }

    public function findById(int $id): InvestigationReceipt
    {
        return $this->receiptQuery()->findOrFail($id);
    }

    public function latestReceiptNumber(string $investigationType): ?string
    {
        $number = InvestigationReceipt::query()
            ->where('investigation_type', $investigationType)
            ->orderByDesc('id')
            ->value('receipt_number');

        return $number === null ? null : (string) $number;
    }

    public function dailyFinancialTotals(string $date, ?int $investigationId = null): array
    {
        $query = DB::table('investigation_receipts as receipts')
            ->leftJoin('investigation_receipt_items as items', 'items.investigation_receipt_id', '=', 'receipts.id')
            ->whereDate('receipts.receipt_date', $date);

        if ($investigationId !== null) {
            $query->where('items.investigation_id', $investigationId);
        }

        $query->where('items.status', 'active');

        $totals = $query
            ->selectRaw(
                'COALESCE(SUM(items.price - items.discount), 0) as investigation_collection'
            )
            ->selectRaw('COALESCE(SUM(items.agent_commission), 0) as agent_commission')
            ->selectRaw('COALESCE(SUM(items.customer_requested_discount), 0) as customer_requested_discount')
            ->selectRaw('COUNT(items.id) as investigation_count')
            ->first();

        return [
            'investigation_collection' => (string) ($totals->investigation_collection ?? '0.00'),
            'agent_commission' => (string) ($totals->agent_commission ?? '0.00'),
            'customer_requested_discount' => (string) ($totals->customer_requested_discount ?? '0.00'),
            'investigation_count' => (int) ($totals->investigation_count ?? 0),
        ];
    }

    public function financialTotalsForPeriod(string $fromDate, string $toDate, ?int $investigationId = null, ?string $investigationType = null, ?string $doctorName = null, ?int $technicianId = null): array
    {
        $query = DB::table('investigation_receipts as receipts')
            ->join('investigation_receipt_items as items', 'items.investigation_receipt_id', '=', 'receipts.id')
            ->join('investigations', 'investigations.id', '=', 'items.investigation_id')
            ->leftJoin('technician_commissions as technician_commissions', 'technician_commissions.investigation_receipt_item_id', '=', 'items.id')
            ->whereBetween('receipts.receipt_date', [$fromDate, $toDate])
            ->where('items.status', 'active');

        if ($investigationId !== null) {
            $query->where('items.investigation_id', $investigationId);
        }
        if ($investigationType !== null) {
            $query->where('receipts.investigation_type', $investigationType);
        }
        if ($doctorName !== null && $doctorName !== '') {
            $query->where('receipts.doctor_name', $doctorName);
        }
        if ($technicianId !== null) {
            $query->where('technician_commissions.technician_id', $technicianId);
        }

        $totals = $query
            ->selectRaw('COALESCE(SUM(items.price - items.discount), 0) as investigation_collection')
            ->selectRaw('COALESCE(SUM(items.agent_commission), 0) as agent_commission')
            ->selectRaw('COALESCE(SUM(items.customer_requested_discount), 0) as customer_requested_discount')
            ->selectRaw('COALESCE(SUM(items.doctor_commission), 0) as doctor_commission')
            ->selectRaw("COALESCE(SUM(CASE WHEN technician_commissions.status IN ('pending', 'paid') THEN technician_commissions.commission_amount ELSE 0 END), 0) as technician_commission")
            ->selectRaw('COUNT(items.id) as investigation_count')
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN LOWER(TRIM(investigations.name)) IN ('laminate', 'laminate*2') THEN items.price - items.discount - items.customer_requested_discount ELSE 0 END), 0) as laminate_amount"
            )
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN LOWER(TRIM(investigations.name)) IN ('laminate', 'laminate*2') THEN items.discount + items.customer_requested_discount ELSE 0 END), 0) as laminate_discount"
            )
            ->selectRaw(
                "COUNT(CASE WHEN LOWER(TRIM(investigations.name)) IN ('laminate', 'laminate*2') AND (items.discount > 0 OR items.customer_requested_discount > 0) THEN items.id ELSE NULL END) as laminate_discount_count"
            )
            ->selectRaw(
                "COUNT(CASE WHEN LOWER(TRIM(investigations.name)) IN ('laminate', 'laminate*2') THEN items.id ELSE NULL END) as laminate_count"
            )
            ->first();

        return [
            'investigation_collection' => (string) ($totals->investigation_collection ?? '0.00'),
            'agent_commission' => (string) ($totals->agent_commission ?? '0.00'),
            'customer_requested_discount' => (string) ($totals->customer_requested_discount ?? '0.00'),
            'doctor_commission' => (string) ($totals->doctor_commission ?? '0.00'),
            'technician_commission' => (string) ($totals->technician_commission ?? '0.00'),
            'investigation_count' => (int) ($totals->investigation_count ?? 0),
            'laminate_amount' => (string) ($totals->laminate_amount ?? '0.00'),
            'laminate_discount' => (string) ($totals->laminate_discount ?? '0.00'),
            'laminate_discount_count' => (int) ($totals->laminate_discount_count ?? 0),
            'laminate_count' => (int) ($totals->laminate_count ?? 0),
        ];
    }

    public function create(array $attributes, array $items): InvestigationReceipt
    {
        $receipt = DB::transaction(function () use ($attributes, $items): InvestigationReceipt {
            $receipt = InvestigationReceipt::query()->create($attributes);
            $this->persistItems($receipt, $items);

            return $receipt;
        });

        return $this->findById($receipt->id);
    }

    public function update(InvestigationReceipt $receipt, array $attributes, array $items): InvestigationReceipt
    {
        DB::transaction(function () use ($receipt, $attributes, $items): void {
            $receipt->fill($attributes)->save();
            $this->syncItems($receipt, $items, isset($attributes['updated_by']) ? (int) $attributes['updated_by'] : null);
        });

        return $this->findById($receipt->id);
    }

    public function delete(InvestigationReceipt $receipt): void
    {
        $receipt->delete();
    }

    public function investigationsByIds(array $investigationIds): Collection
    {
        if ($investigationIds === []) {
            return collect();
        }

        return Investigation::query()->whereIn('id', $investigationIds)->get(['id', 'name', 'price']);
    }

    public function activeInvestigationTechnicians(array $technicianIds): Collection
    {
        if ($technicianIds === []) {
            return collect();
        }

        return User::query()
            ->select(['id', 'name'])
            ->whereIn('id', $technicianIds)
            ->where('is_active', true)
            ->whereHas('roles', function (Builder $query): void {
                $query->whereIn('name', ['technishian', 'technician'])->where('guard_name', 'web');
            })
            ->get();
    }

    /** @param list<array{attributes: array<string, mixed>, commission: array<string, mixed>|null}> $items */
    private function persistItems(InvestigationReceipt $receipt, array $items): void
    {
        foreach ($items as $preparedItem) {
            $receiptItem = $receipt->items()->create($preparedItem['attributes']);
            if ($preparedItem['commission'] !== null) {
                $receiptItem->technicianCommission()->create($preparedItem['commission']);
            }
        }
    }

    /** @param list<array{attributes: array<string, mixed>, commission: array<string, mixed>|null}> $items */
    private function syncItems(InvestigationReceipt $receipt, array $items, ?int $cancelledByUserId): void
    {
        $existingItems = $receipt->items->keyBy('investigation_id');
        $retainedItemIds = [];

        foreach ($items as $preparedItem) {
            $investigationId = (int) $preparedItem['attributes']['investigation_id'];
            $receiptItem = $existingItems->get($investigationId);

            if ($receiptItem === null) {
                $receiptItem = $receipt->items()->create($preparedItem['attributes']);
            } else {
                $receiptItem->fill($preparedItem['attributes']);
                $receiptItem->status = 'active';
                $receiptItem->cancelled_at = null;
                $receiptItem->cancelled_by_user_id = null;
                $receiptItem->save();
            }

            $retainedItemIds[] = $receiptItem->id;
            $commission = $preparedItem['commission'];
            $existingCommission = $receiptItem->technicianCommission;

            if ($commission !== null) {
                if ($existingCommission === null) {
                    $receiptItem->technicianCommission()->create($commission);
                } else {
                    $existingCommission->fill($commission)->save();
                }
            } elseif ($existingCommission !== null && $existingCommission->status !== 'paid') {
                $existingCommission->status = 'cancelled';
                $existingCommission->save();
            }
        }

        foreach ($existingItems as $existingItem) {
            if (in_array($existingItem->id, $retainedItemIds, true) || $existingItem->status === 'cancelled') {
                continue;
            }

            $existingItem->status = 'cancelled';
            $existingItem->cancelled_at = now();
            $existingItem->cancelled_by_user_id = $cancelledByUserId;
            $existingItem->save();

            $existingCommission = $existingItem->technicianCommission;
            if ($existingCommission !== null && $existingCommission->status !== 'paid') {
                $existingCommission->status = 'cancelled';
                $existingCommission->save();
            }
        }
    }

    /** @return Builder<InvestigationReceipt> */
    private function receiptQuery(): Builder
    {
        return InvestigationReceipt::query()->with([
            'items.investigation',
            'items.investigationDoneBy:id,name',
            'items.technicianCommission',
            'updatedBy:id,name',
        ]);
    }
}
