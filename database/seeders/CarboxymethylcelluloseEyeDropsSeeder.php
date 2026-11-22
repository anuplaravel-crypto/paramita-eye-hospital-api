<?php

namespace Database\Seeders;

use App\Models\Dosage;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class CarboxymethylcelluloseEyeDropsSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Aquafresh Liquigel',
            'Aquafresh PF Liquigel',
            'Bestfresh',
            'Bestfresh SV',
            'Drylief',
            'Drylief SUD',
            'Everfresh',
            'Freshfil',
            'Freshfil Mono',
            'Lacrigel',
            'Lacrigel OSD',
            'Lubgel',
            'Sinafresh Liquigel',
            'Tearfresh Liquigel',
            'TR-Care',
        ];

        foreach ($brands as $brand) {
            $dosageFormId = Dosage::query()->where('name', 'Eye Drops')->firstOrFail()->id;
            Medicine::query()->updateOrCreate(
                [
                    'generic_name' => 'Carboxymethylcellulose Sodium',
                    'brand_name' => $brand,
                    'dosage_form_id' => $dosageFormId,
                ],
                [
                    'name' => $brand.' Eye Drops',
                    'strength' => '1%',
                    'category' => 'Ocular Lubricant',
                    'route' => 'Ophthalmic',
                    'is_active' => true,
                    'notes' => null,
                ]
            );
        }
    }
}
