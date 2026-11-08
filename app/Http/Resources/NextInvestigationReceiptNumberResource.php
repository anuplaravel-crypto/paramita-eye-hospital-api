<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NextInvestigationReceiptNumberResource extends JsonResource
{
    /** @return array{receipt_number: string} */
    public function toArray(Request $request): array
    {
        return ['receipt_number' => (string) $this->resource];
    }
}
