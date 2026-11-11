<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvestigationReportSummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'from_date' => (string) $this->resource['from_date'],
            'to_date' => (string) $this->resource['to_date'],
            'investigation_id' => $this->resource['investigation_id'],
            'total_investigation_collection' => (string) $this->resource['total_investigation_collection'],
            'total_agent_commission' => (string) $this->resource['total_agent_commission'],
            'total_customer_requested_discount' => (string) $this->resource['total_customer_requested_discount'],
            'cash_in_hand' => (string) $this->resource['cash_in_hand'],
            'actual_cash_in_hand' => (string) $this->resource['actual_cash_in_hand'],
            'total_doctor_commission' => (string) $this->resource['total_doctor_commission'],
            'total_technician_commission' => (string) $this->resource['total_technician_commission'],
            'total_investigation_count' => (int) $this->resource['total_investigation_count'],
            'total_laminate_amount' => (string) $this->resource['total_laminate_amount'],
            'total_laminate_discount' => (string) $this->resource['total_laminate_discount'],
            'total_laminate_discount_count' => (int) $this->resource['total_laminate_discount_count'],
            'total_laminate_count' => (int) $this->resource['total_laminate_count'],
            'actual_cash_after_laminate' => (string) $this->resource['actual_cash_after_laminate'],
        ];
    }
}
