<?php

namespace Database\Factories;

use App\Models\InvestigationReceipt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InvestigationReceipt>
 */
class InvestigationReceiptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'receipt_date' => now()->toDateString(),
            'investigation_type' => 'indoor',
            'receipt_number' => 'IR-'.fake()->unique()->numerify('######'),
            'patient_name' => fake()->name(),
            'contact_number' => fake()->optional()->phoneNumber(),
        ];
    }
}
