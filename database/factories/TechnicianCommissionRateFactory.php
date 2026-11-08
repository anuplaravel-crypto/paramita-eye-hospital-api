<?php

namespace Database\Factories;

use App\Models\Investigation;
use App\Models\TechnicianCommissionRate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TechnicianCommissionRate> */
class TechnicianCommissionRateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'investigation_id' => Investigation::factory(),
            'commission_amount' => fake()->randomFloat(2, 0, 1000),
            'is_active' => true,
        ];
    }
}
