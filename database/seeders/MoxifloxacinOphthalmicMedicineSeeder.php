<?php

namespace Database\Seeders;

use App\Models\Dosage;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MoxifloxacinOphthalmicMedicineSeeder extends Seeder
{
    public function run(): void
    {
        $dropBrands = [
            'Optimox',
            'Moxibac',
            'Kilgen',
            'Moxilocin',
            'Vigalon',
            'Iventi',
            'Floromox',
            'Moxigen',
            'Moxigram',
            'Moxivin',
            'Moxquin',
            'Odycin',
            'Visomox',
        ];

        $ointmentBrands = [
            'Optimox',
            'Moxibac',
            'Moxilocin',
            'Vigalon',
            'Floromox',
            'Moxigen',
        ];

        foreach ($dropBrands as $brand) {
            $this->saveMedicine($brand, 'Eye Drops');
        }

        foreach ($ointmentBrands as $brand) {
            $this->saveMedicine($brand, 'Eye Ointment');
        }
    }

    private function saveMedicine(string $brand, string $dosageForm): void
    {
        $dosageFormId = Dosage::query()->where('name', $dosageForm)->firstOrFail()->id;
        Medicine::query()->updateOrCreate(
            [
                'generic_name' => 'Moxifloxacin Hydrochloride',
                'brand_name' => $brand,
                'dosage_form_id' => $dosageFormId,
            ],
            [
                'name' => $brand.' '.$dosageForm,
                'strength' => '0.5%',
                'category' => 'Antibiotic',
                'route' => 'Ophthalmic',
                'is_active' => true,
                'notes' => null,
            ]
        );
    }
}
