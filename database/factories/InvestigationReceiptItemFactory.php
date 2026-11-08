<?php

namespace Database\Factories;

use App\Models\Investigation;
use App\Models\InvestigationReceipt;
use App\Models\InvestigationReceiptItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InvestigationReceiptItem>
 */
class InvestigationReceiptItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'investigation_receipt_id' => InvestigationReceipt::factory(),
            'investigation_id' => Investigation::factory(),
            'price' => fake()->randomFloat(2, 100, 6000),
            'discount' => 0,
            'customer_requested_discount' => 0,
            'agent_commission' => null,
            'doctor_commission' => null,
            'investigation_done_by_user_id' => null,
        ];
    }
}
