<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DailyInvestigationReceiptSummaryResource extends JsonResource
{
    /** @return array{date: string, total_investigation_collection: string, total_agent_commission: string, total_customer_requested_discount: string, cash_in_hand: string, total_investigation_count: int} */
    public function toArray(Request $request): array
    {
        return [
            'date' => (string) $this->resource['date'],
            'total_investigation_collection' => (string) $this->resource['total_investigation_collection'],
            'total_agent_commission' => (string) $this->resource['total_agent_commission'],
            'total_customer_requested_discount' => (string) $this->resource['total_customer_requested_discount'],
            'cash_in_hand' => (string) $this->resource['cash_in_hand'],
            'total_investigation_count' => (int) $this->resource['total_investigation_count'],
        ];
    }
}
