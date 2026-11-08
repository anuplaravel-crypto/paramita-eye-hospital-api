<?php

namespace App\Services;

use App\Models\TechnicianCommission;
use App\Repositories\Contracts\TechnicianCommissionRepository;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class TechnicianCommissionService
{
    public function __construct(private TechnicianCommissionRepository $commissionRepository) {}

    /** @return Collection<int, TechnicianCommission> */
    public function getCommissions(): Collection
    {
        return $this->commissionRepository->all();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Collection<int, TechnicianCommission>
     */
    public function markReceiptPaid(int $receiptId, array $data): Collection
    {
        $commissions = $this->commissionRepository->markPendingForReceiptPaid($receiptId, [
            'status' => 'paid',
            'paid_at' => $data['paid_at'],
            'paid_by_user_id' => $data['paid_by_user_id'],
            'payment_reference' => $data['payment_reference'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        if ($commissions->isEmpty()) {
            throw ValidationException::withMessages([
                'receipt' => 'This receipt has no unpaid technician commission to pay.',
            ]);
        }

        return $commissions;
    }

    public function hasPaidForReceipt(int $receiptId): bool
    {
        return $this->commissionRepository->hasPaidForReceipt($receiptId);
    }
}
