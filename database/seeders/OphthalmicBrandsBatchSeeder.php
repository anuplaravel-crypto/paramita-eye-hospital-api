<?php

namespace Database\Seeders;

use App\Models\Dosage;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class OphthalmicBrandsBatchSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            ['brand' => 'Tobidex', 'generic' => 'Dexamethasone + Tobramycin', 'strength' => '0.1% + 0.3%', 'form' => 'Eye Ointment', 'category' => 'Antibiotic + Corticosteroid'],
            ['brand' => 'Tobidex', 'generic' => 'Dexamethasone + Tobramycin', 'strength' => '0.1% + 0.3%', 'form' => 'Eye Drops', 'category' => 'Antibiotic + Corticosteroid'],
            ['brand' => 'T-Mycin Plus', 'generic' => 'Dexamethasone + Tobramycin', 'strength' => '0.1% + 0.3%', 'form' => 'Eye Ointment', 'category' => 'Antibiotic + Corticosteroid'],
            ['brand' => 'Aprocin', 'generic' => 'Ciprofloxacin', 'strength' => '0.3%', 'form' => 'Eye Drops', 'category' => 'Antibiotic'],
            ['brand' => 'Cero', 'generic' => 'Ciprofloxacin', 'strength' => '0.3%', 'form' => 'Eye Ointment', 'category' => 'Antibiotic'],
            ['brand' => 'Dexchlor', 'generic' => 'Dexamethasone + Chloramphenicol', 'strength' => '0.1% + 0.5%', 'form' => 'Eye Drops', 'category' => 'Antibiotic + Corticosteroid'],
            ['brand' => 'Tear', 'generic' => 'Hypromellose', 'strength' => '0.5%', 'form' => 'Eye Drops', 'category' => 'Ocular Lubricant'],
            ['brand' => 'Olopta', 'generic' => 'Olopatadine Hydrochloride', 'strength' => '0.1%', 'form' => 'Eye Drops', 'category' => 'Anti-allergic'],
            ['brand' => 'Olopta DS', 'generic' => 'Olopatadine Hydrochloride', 'strength' => '0.2%', 'form' => 'Eye Drops', 'category' => 'Anti-allergic'],
            ['brand' => 'AFM-Plus', 'generic' => 'Fluorometholone + Gentamicin', 'strength' => '0.1% + 0.3%', 'form' => 'Eye Drops', 'category' => 'Antibiotic + Corticosteroid'],
            ['brand' => 'AFM-Plus', 'generic' => 'Fluorometholone + Gentamicin', 'strength' => '0.1% + 0.3%', 'form' => 'Eye Ointment', 'category' => 'Antibiotic + Corticosteroid'],
            ['brand' => 'Optimox XG', 'generic' => 'Moxifloxacin Hydrochloride + Xanthan Gum', 'strength' => '0.5% + 0.4%', 'form' => 'Eye Drops', 'category' => 'Antibiotic'],
            ['brand' => 'AFM', 'generic' => 'Fluorometholone', 'strength' => '0.1%', 'form' => 'Eye Drops', 'category' => 'Corticosteroid'],
            ['brand' => 'Lotepred', 'generic' => 'Loteprednol Etabonate', 'strength' => '0.5%', 'form' => 'Eye Drops', 'category' => 'Corticosteroid'],
            ['brand' => 'Lotepred', 'generic' => 'Loteprednol Etabonate', 'strength' => '0.5%', 'form' => 'Eye Gel', 'category' => 'Corticosteroid'],
        ];

        foreach ($medicines as $medicine) {
            $dosageFormId = Dosage::query()->where('name', $medicine['form'])->firstOrFail()->id;
            Medicine::query()->updateOrCreate(
                [
                    'generic_name' => $medicine['generic'],
                    'brand_name' => $medicine['brand'],
                    'strength' => $medicine['strength'],
                    'dosage_form_id' => $dosageFormId,
                ],
                [
                    'name' => $medicine['brand'].' '.$medicine['form'],
                    'category' => $medicine['category'],
                    'route' => 'Ophthalmic',
                    'is_active' => true,
                    'notes' => null,
                ]
            );
        }
    }
}
