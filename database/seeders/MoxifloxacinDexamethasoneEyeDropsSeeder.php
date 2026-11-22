<?php

namespace Database\Seeders;

use App\Models\Dosage;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MoxifloxacinDexamethasoneEyeDropsSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Dexamox',
            'Cinagen-D',
            'Flomox D',
            'Floromox-D',
            'Iventi-D',
            'Vigalon-D',
            'Kilgen-D',
            'Moxidex',
            'Moxigen D',
            'Moxigram-D',
            'Moxilocin D',
            'Moxquin D',
            'Visomox D',
        ];

        foreach ($brands as $brand) {
            $dosageFormId = Dosage::query()->where('name', 'Eye Drops')->firstOrFail()->id;
            Medicine::query()->updateOrCreate(
                [
                    'generic_name' => 'Moxifloxacin Hydrochloride + Dexamethasone',
                    'brand_name' => $brand,
                    'dosage_form_id' => $dosageFormId,
                ],
                [
                    'name' => $brand.' Eye Drops',
                    'strength' => '0.5% + 0.1%',
                    'category' => 'Antibiotic + Corticosteroid',
                    'route' => 'Ophthalmic',
                    'is_active' => true,
                    'notes' => null,
                ]
            );
        }
    }
}
