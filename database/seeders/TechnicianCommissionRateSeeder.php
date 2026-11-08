<?php

namespace Database\Seeders;

use App\Models\Investigation;
use App\Models\TechnicianCommissionRate;
use Illuminate\Database\Seeder;

class TechnicianCommissionRateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            'B-Scan - One Eye' => 200,
            'B-Scan - B/E Eye' => 400,
            'Color Photography' => 150,
            'VFA' => 200,
            'Pachy Metry' => 200,
            'O.C.T - One Eye' => 400,
            'O.C.T - B/E' => 400,
        ];

        foreach ($rates as $investigationName => $commissionAmount) {
            $investigation = Investigation::query()->where('name', $investigationName)->first();
            if ($investigation === null) {
                continue;
            }

            TechnicianCommissionRate::query()->firstOrCreate(
                ['investigation_id' => $investigation->id],
                ['commission_amount' => $commissionAmount, 'is_active' => true]
            );
        }
    }
}
