<?php

namespace Database\Seeders;

use App\Models\Investigation;
use Illuminate\Database\Seeder;

class InvestigationSeeder extends Seeder
{
    public function run(): void
    {
        $investigations = [
            ['name' => 'SPT Test', 'price' => 100],
            ['name' => 'G.A.T Test', 'price' => 200],
            ['name' => 'IOP + NCT', 'price' => 200],
            ['name' => 'A-Scan', 'price' => 700],
            ['name' => 'B-Scan - One Eye', 'price' => 1500],
            ['name' => 'B-Scan - B/E Eye', 'price' => 3000],
            ['name' => 'VFA', 'price' => 1500],
            ['name' => 'Color Photography', 'price' => 1200],
            ['name' => 'FFA', 'price' => 3000],
            ['name' => 'Wash', 'price' => 100],
            ['name' => 'ECG', 'price' => 200],
            ['name' => 'Laminate', 'price' => 50],
            ['name' => 'YAG Laser', 'price' => 3000],
            ['name' => 'Pachy Metry', 'price' => 800],
            ['name' => 'O.C.T - B/E', 'price' => 6000],
            ['name' => 'O.C.T - One Eye', 'price' => 4000],
            ['name' => 'O.C.T Angiography - B/E', 'price' => 6000],
            ['name' => 'O.C.T Angiography - One Eye', 'price' => 4000],
            ['name' => 'Application Tonometry', 'price' => 200],
        ];

        foreach ($investigations as $investigation) {
            Investigation::query()->firstOrCreate(
                ['name' => $investigation['name']],
                ['price' => $investigation['price']]
            );
        }
    }
}
