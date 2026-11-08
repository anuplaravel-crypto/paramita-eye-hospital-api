<?php

namespace App\Http\Requests;

class StoreInvestigationReceiptRequest extends InvestigationReceiptRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->receiptRules();
    }
}
