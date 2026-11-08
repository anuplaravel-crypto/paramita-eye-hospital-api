<?php

namespace Database\Factories;

use App\Models\Investigation;
use App\Models\InvestigationReceiptItem;
use App\Models\TechnicianCommission;
use App\Models\TechnicianCommissionRate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TechnicianCommission> */
class TechnicianCommissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'investigation_receipt_item_id' => InvestigationReceiptItem::factory(),
            'technician_id' => User::factory(),
            'technician_name' => fake()->name(),
            'investigation_id' => Investigation::factory(),
            'investigation_name' => fake()->words(2, true),
            'technician_commission_rate_id' => TechnicianCommissionRate::factory(),
            'commission_amount' => fake()->randomFloat(2, 1, 1000),
            'status' => 'pending',
        ];
    }
}
