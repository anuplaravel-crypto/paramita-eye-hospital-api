<?php

namespace App\Repositories\Contracts;

use App\Models\InvestigationReceipt;
use App\Models\User;
use Illuminate\Support\Collection;

interface InvestigationReceiptRepository
{
    /** @return Collection<int, InvestigationReceipt> */
    public function all(): Collection;

    public function findById(int $id): InvestigationReceipt;

    public function latestReceiptNumber(string $investigationType): ?string;

    /** @return array{investigation_collection: string, agent_commission: string, customer_requested_discount: string, investigation_count: int} */
    public function dailyFinancialTotals(string $date, ?int $investigationId = null): array;

    /** @return array{investigation_collection: string, agent_commission: string, customer_requested_discount: string, doctor_commission: string, technician_commission: string, investigation_count: int, laminate_amount: string, laminate_discount: string, laminate_discount_count: int, laminate_count: int} */
    public function financialTotalsForPeriod(string $fromDate, string $toDate, ?int $investigationId = null, ?string $investigationType = null, ?string $doctorName = null, ?int $technicianId = null): array;

    /** @param array<string, mixed> $attributes @param list<array{attributes: array<string, mixed>, commission: array<string, mixed>|null}> $items */
    public function create(array $attributes, array $items): InvestigationReceipt;

    /** @param array<string, mixed> $attributes @param list<array{attributes: array<string, mixed>, commission: array<string, mixed>|null}> $items */
    public function update(InvestigationReceipt $receipt, array $attributes, array $items): InvestigationReceipt;

    public function delete(InvestigationReceipt $receipt): void;

    /** @param list<int> $investigationIds @return Collection<int, \App\Models\Investigation> */
    public function investigationsByIds(array $investigationIds): Collection;

    /** @param list<int> $technicianIds @return Collection<int, User> */
    public function activeInvestigationTechnicians(array $technicianIds): Collection;
}
