<?php

namespace App\Http\Requests;

class UpdateInvestigationReceiptRequest extends InvestigationReceiptRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->receiptRules((int) $this->route('investigation_receipt'));
    }
}
