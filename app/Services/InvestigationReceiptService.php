<?php

namespace App\Services;

use App\Models\InvestigationOrderItem;
use App\Models\InvestigationReceipt;
use App\Repositories\Contracts\InvestigationReceiptRepository;
use App\Repositories\Contracts\TechnicianCommissionRateRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvestigationReceiptService
{
    public function __construct(
        private InvestigationReceiptRepository $receiptRepository,
        private TechnicianCommissionRateRepository $rateRepository,
        private TechnicianCommissionService $commissionService
    ) {}

    /** @return Collection<int, InvestigationReceipt> */
    public function getReceipts(): Collection
    {
        return $this->receiptRepository->all();
    }

    public function getReceipt(int $id): InvestigationReceipt
    {
        return $this->receiptRepository->findById($id);
    }

    /** @return list<array<string, mixed>> */
    public function pendingOrders(?string $search = null, ?string $investigationType = null, ?string $orderDate = null): array
    {
        $query = InvestigationOrderItem::query()
            ->with(['order.consultation.appointment.doctor:id,name,type', 'order.consultation.appointment.patient:id,name,age,gender,phone', 'investigation:id,name'])
            ->where('status', 'pending')
            ->whereDoesntHave('receiptItem')
            ->whereHas('order', function ($orderQuery) use ($orderDate): void {
                if ($orderDate !== null) {
                    $orderQuery->whereDate('ordered_at', $orderDate);
                }
            })
            ->whereHas('order.consultation.appointment', function ($appointmentQuery) use ($investigationType): void {
                if ($investigationType !== null) {
                    $appointmentQuery->whereHas('doctor', fn ($doctorQuery) => $doctorQuery->where('type', $investigationType));
                }
            });

        $term = trim((string) $search);
        if ($term !== '') {
            $like = '%'.$term.'%';
            $query->where(function ($query) use ($like): void {
                $query->whereHas('order.consultation.appointment', function ($appointmentQuery) use ($like): void {
                    $appointmentQuery->whereHas('patient', fn ($patients) => $patients
                        ->where('name', 'like', $like)
                        ->orWhere('phone', 'like', $like))
                        ->orWhere('serial_number', 'like', $like);
                })->orWhereHas('order', fn ($orderQuery) => $orderQuery->where('id', 'like', $like));
            });
        }

        return $query->latest('id')->limit(300)->get()->map(function (InvestigationOrderItem $item): array {
            $appointment = $item->order?->consultation?->appointment;
            $doctor = $appointment?->doctor;

            return [
                'order_id' => $item->investigation_order_id,
                'order_item_id' => $item->id,
                'appointment_serial_number' => $appointment?->serial_number,
                'appointment_date' => $appointment?->date?->format('Y-m-d'),
                'patient_name' => $appointment?->patient?->name,
                'age' => $appointment?->patient?->age,
                'gender' => $appointment?->patient?->gender,
                'contact_number' => $appointment?->patient?->phone,
                'doctor_name' => $doctor?->name,
                'investigation_type' => $doctor?->type,
                'investigation_id' => $item->investigation_id,
                'investigation_name' => $item->investigation?->name,
                'price' => $item->price,
                'doctor_discount' => $item->doctor_discount,
                'payable_amount' => number_format((float) $item->price - (float) $item->doctor_discount, 2, '.', ''),
                'ordered_at' => $item->order?->ordered_at?->toIso8601String(),
            ];
        })->values()->all();
    }

    public function nextReceiptNumber(string $investigationType): string
    {
        $lastNumber = $this->receiptRepository->latestReceiptNumber($investigationType);
        if ($lastNumber === null || $lastNumber === '') {
            return '1';
        }

        if (preg_match('/^(.*?)(\d+)$/', $lastNumber, $matches) !== 1) {
            return '1';
        }

        $nextDigits = (string) ((int) $matches[2] + 1);

        return $matches[1].str_pad($nextDigits, strlen($matches[2]), '0', STR_PAD_LEFT);
    }

    /** @return array{date: string, total_investigation_collection: string, total_agent_commission: string, total_customer_requested_discount: string, cash_in_hand: string, total_investigation_count: int} */
    public function dailyFinancialSummary(string $date, ?int $investigationId = null): array
    {
        $totals = $this->receiptRepository->dailyFinancialTotals($date, $investigationId);
        $collection = (float) $totals['investigation_collection'];
        $agentCommission = (float) $totals['agent_commission'];
        $customerRequestedDiscount = (float) $totals['customer_requested_discount'];

        return [
            'date' => $date,
            'total_investigation_collection' => number_format($collection, 2, '.', ''),
            'total_agent_commission' => number_format($agentCommission, 2, '.', ''),
            'total_customer_requested_discount' => number_format($customerRequestedDiscount, 2, '.', ''),
            'cash_in_hand' => number_format($collection - $agentCommission - $customerRequestedDiscount, 2, '.', ''),
            'total_investigation_count' => $totals['investigation_count'],
        ];
    }

    /** @return array{from_date: string, to_date: string, investigation_id: ?int, total_investigation_collection: string, total_agent_commission: string, total_customer_requested_discount: string, cash_in_hand: string, actual_cash_in_hand: string, total_doctor_commission: string, total_technician_commission: string, total_investigation_count: int, total_laminate_amount: string, total_laminate_discount: string, total_laminate_discount_count: int, total_laminate_count: int, actual_cash_after_laminate: string} */
    public function financialSummaryForPeriod(string $fromDate, string $toDate, ?int $investigationId = null, ?string $investigationType = null, ?string $doctorName = null, ?int $technicianId = null): array
    {
        $totals = $this->receiptRepository->financialTotalsForPeriod($fromDate, $toDate, $investigationId, $investigationType, $doctorName, $technicianId);

        $collection = (float) $totals['investigation_collection'];
        $agentCommission = (float) $totals['agent_commission'];
        $requestedDiscount = (float) $totals['customer_requested_discount'];
        $doctorCommission = (float) $totals['doctor_commission'];
        $technicianCommission = (float) $totals['technician_commission'];
        $laminateAmount = (float) $totals['laminate_amount'];
        $laminateDiscount = (float) $totals['laminate_discount'];
        $actualCashInHand = $collection - $agentCommission - $requestedDiscount - $doctorCommission - $technicianCommission;

        return [
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'investigation_id' => $investigationId,
            'total_investigation_collection' => number_format($collection, 2, '.', ''),
            'total_agent_commission' => number_format($agentCommission, 2, '.', ''),
            'total_customer_requested_discount' => number_format($requestedDiscount, 2, '.', ''),
            'cash_in_hand' => number_format($collection - $agentCommission - $requestedDiscount, 2, '.', ''),
            'actual_cash_in_hand' => number_format($actualCashInHand, 2, '.', ''),
            'total_doctor_commission' => number_format($doctorCommission, 2, '.', ''),
            'total_technician_commission' => number_format($technicianCommission, 2, '.', ''),
            'total_investigation_count' => $totals['investigation_count'],
            'total_laminate_amount' => number_format($laminateAmount, 2, '.', ''),
            'total_laminate_discount' => number_format($laminateDiscount, 2, '.', ''),
            'total_laminate_discount_count' => $totals['laminate_discount_count'],
            'total_laminate_count' => $totals['laminate_count'],
            'actual_cash_after_laminate' => number_format($collection - $laminateAmount, 2, '.', ''),
        ];
    }

    /** @param array<string, mixed> $data */
    public function createReceipt(array $data): InvestigationReceipt
    {
        return DB::transaction(fn (): InvestigationReceipt => $this->receiptRepository->create(
            $this->receiptAttributes($data),
            $this->prepareItems($data['items'], null, $data)
        ));
    }

    /** @param array<string, mixed> $data */
    public function updateReceipt(int $id, array $data): InvestigationReceipt
    {
        $receipt = $this->receiptRepository->findById($id);
        $this->ensureReceiptHasNoPaidCommissions($id, 'items');

        return DB::transaction(fn (): InvestigationReceipt => $this->receiptRepository->update(
            $receipt,
            $this->receiptAttributes($data),
            $this->prepareItems($data['items'], $receipt, $data)
        ));
    }

    public function deleteReceipt(int $id): void
    {
        $receipt = $this->receiptRepository->findById($id);
        $this->ensureReceiptHasNoPaidCommissions($id, 'receipt');
        if ($receipt->items()->whereNotNull('investigation_order_item_id')->exists()) {
            throw ValidationException::withMessages([
                'receipt' => 'A receipt created from a doctor order cannot be deleted. Cancel it through the billing correction workflow.',
            ]);
        }
        $this->receiptRepository->delete($receipt);
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array{attributes: array<string, mixed>, commission: array<string, mixed>|null}>
     */
    private function prepareItems(array $items, ?InvestigationReceipt $receipt = null, ?array $receiptData = null): array
    {
        $investigationIds = array_values(array_unique(array_map(
            static fn (array $item): int => (int) $item['investigation_id'],
            $items
        )));
        $investigations = $this->receiptRepository->investigationsByIds($investigationIds)->keyBy('id');
        $rates = $this->rateRepository->activeForInvestigations($investigationIds);
        $technicianIds = array_values(array_unique(array_filter(array_map(
            static fn (array $item): ?int => isset($item['investigation_done_by_user_id'])
                ? (int) $item['investigation_done_by_user_id']
                : null,
            $items
        ))));
        $technicians = $this->receiptRepository->activeInvestigationTechnicians($technicianIds)->keyBy('id');
        $existingItems = $receipt?->items()->with('investigationOrderItem.receiptItem')->get()->keyBy('investigation_id');
        $orderItemIds = [];
        foreach ($items as $item) {
            $existingItem = $existingItems?->get((int) $item['investigation_id']);
            $id = $item['investigation_order_item_id'] ?? $existingItem?->investigation_order_item_id;
            if ($id !== null && $id !== '') {
                $orderItemIds[] = (int) $id;
            }
        }
        $linkedExistingIds = $existingItems?->filter(fn ($existingItem): bool => $existingItem->status === 'active' && $existingItem->investigation_order_item_id !== null
        )->pluck('investigation_order_item_id')->map(fn ($id): int => (int) $id)->all() ?? [];
        if (array_diff($linkedExistingIds, $orderItemIds) !== []) {
            throw ValidationException::withMessages(['items' => 'Doctor-ordered investigations on a receipt cannot be removed from the receipt.']);
        }
        if (count($orderItemIds) !== count(array_unique($orderItemIds))) {
            throw ValidationException::withMessages(['items' => 'An investigation order item can only be billed once.']);
        }
        $orderItems = $orderItemIds === [] ? collect() : InvestigationOrderItem::query()
            ->with(['order.consultation.appointment.doctor', 'order.consultation.appointment.patient:id,name,age,gender,phone', 'receiptItem'])
            ->whereIn('id', array_unique($orderItemIds))
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
        $preparedItems = [];

        foreach ($items as $index => $item) {
            $investigationId = (int) $item['investigation_id'];
            $investigation = $investigations->get($investigationId);
            if ($investigation === null) {
                throw ValidationException::withMessages([
                    "items.{$index}.investigation_id" => 'Select a valid investigation.',
                ]);
            }

            $technicianId = isset($item['investigation_done_by_user_id'])
                ? (int) $item['investigation_done_by_user_id']
                : null;
            $technician = $technicianId === null ? null : $technicians->get($technicianId);
            if ($technicianId !== null && $technician === null) {
                throw ValidationException::withMessages([
                    "items.{$index}.investigation_done_by_user_id" => 'Select an active investigation technician.',
                ]);
            }

            $rate = $rates->get($investigationId);
            $existingItem = $existingItems?->get($investigationId);
            $orderItemId = $item['investigation_order_item_id'] ?? $existingItem?->investigation_order_item_id;
            $orderItem = $orderItemId === null || $orderItemId === '' ? null : $orderItems->get((int) $orderItemId);
            if ($orderItemId !== null && $orderItemId !== '' && $orderItem === null) {
                throw ValidationException::withMessages(["items.{$index}.investigation_order_item_id" => 'This investigation order item could not be found.']);
            }
            if ($orderItem !== null) {
                $orderItemReceipt = $orderItem->receiptItem;
                $sameReceiptItem = $existingItem !== null && $orderItemReceipt?->is($existingItem);
                if ($orderItem->status !== 'pending' || ($orderItemReceipt !== null && ! $sameReceiptItem)) {
                    throw ValidationException::withMessages(["items.{$index}.investigation_order_item_id" => 'This investigation order item has already been billed or cancelled.']);
                }
                if ((int) $orderItem->investigation_id !== $investigationId) {
                    throw ValidationException::withMessages(["items.{$index}.investigation_order_item_id" => 'The selected investigation does not match the doctor order.']);
                }
                $appointment = $orderItem->order?->consultation?->appointment;
                $doctor = $appointment?->doctor;
                if (
                    $appointment === null
                    || $doctor === null
                    || strtolower((string) ($receiptData['investigation_type'] ?? '')) !== strtolower((string) $doctor->type)
                    || strcasecmp(trim((string) ($receiptData['patient_name'] ?? '')), trim((string) $appointment->patient?->name)) !== 0
                    || trim((string) ($receiptData['contact_number'] ?? '')) !== trim((string) $appointment->patient?->phone)
                    || strcasecmp(trim((string) ($receiptData['doctor_name'] ?? '')), trim((string) $doctor->name)) !== 0
                ) {
                    throw ValidationException::withMessages(["items.{$index}.investigation_order_item_id" => 'Receipt patient, doctor, and type must match the doctor order.']);
                }
                if (round((float) ($item['discount'] ?? 0), 2) !== round((float) $orderItem->doctor_discount, 2)) {
                    throw ValidationException::withMessages(["items.{$index}.discount" => 'The doctor-approved discount cannot be changed at the cash counter.']);
                }
            }
            $existingCommission = $existingItem?->technicianCommission;
            $commissionAmount = (float) ($rate?->commission_amount ?? 0);
            $rateId = $rate?->id;
            $technicianName = $technician?->name;
            $investigationName = $investigation->name;
            $hasExistingCommissionForSameTechnician = false;

            if (
                $existingCommission !== null
                && (
                    ($existingItem->investigation_done_by_user_id === null && $technicianId === null)
                    || (int) $existingItem->investigation_done_by_user_id === $technicianId
                )
            ) {
                $hasExistingCommissionForSameTechnician = true;
                if ($rate === null) {
                    $commissionAmount = (float) $existingCommission->commission_amount;
                    $rateId = $existingCommission->technician_commission_rate_id;
                }
                $technicianName = $existingCommission->technician_name;
                $investigationName = $existingCommission->investigation_name;
            }

            if ($commissionAmount > 0 && $technicianId === null) {
                throw ValidationException::withMessages([
                    "items.{$index}.investigation_done_by_user_id" => 'Select the technician who completed this investigation to assign commission.',
                ]);
            }

            $preparedItems[] = [
                'attributes' => [
                    'investigation_id' => $investigationId,
                    'price' => $orderItem?->price ?? $existingItem?->price ?? $investigation->price,
                    'discount' => $item['discount'] ?? 0,
                    'customer_requested_discount' => $item['customer_requested_discount'] ?? 0,
                    'agent_commission' => $item['agent_commission'] ?? null,
                    'doctor_commission' => $item['doctor_commission'] ?? null,
                    'investigation_done_by_user_id' => $technicianId,
                    'investigation_order_item_id' => $orderItem?->id ?? $existingItem?->investigation_order_item_id,
                ],
                'commission' => $commissionAmount > 0 || $hasExistingCommissionForSameTechnician ? [
                    'technician_id' => $technicianId,
                    'technician_name' => $technicianName,
                    'investigation_id' => $investigationId,
                    'investigation_name' => $investigationName,
                    'technician_commission_rate_id' => $rateId,
                    'commission_amount' => $commissionAmount,
                    'status' => 'pending',
                ] : null,
            ];
        }

        return $preparedItems;
    }

    private function ensureReceiptHasNoPaidCommissions(int $receiptId, string $errorKey): void
    {
        if ($this->commissionService->hasPaidForReceipt($receiptId)) {
            throw ValidationException::withMessages([
                $errorKey => 'This receipt cannot be changed or deleted because a technician commission has already been paid.',
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{receipt_date: string, investigation_type: string, receipt_number: string, patient_name: string, doctor_name: ?string, updated_by: ?int, contact_number: ?string}
     */
    private function receiptAttributes(array $data): array
    {
        return [
            'receipt_date' => $data['receipt_date'],
            'investigation_type' => $data['investigation_type'],
            'receipt_number' => $data['receipt_number'],
            'patient_name' => $data['patient_name'],
            'doctor_name' => $data['doctor_name'] ?? null,
            'updated_by' => $data['updated_by'] ?? null,
            'contact_number' => $data['contact_number'] ?? null,
        ];
    }
}
