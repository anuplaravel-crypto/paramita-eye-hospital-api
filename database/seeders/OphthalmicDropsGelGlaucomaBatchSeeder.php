<?php

namespace Database\Seeders;

use App\Models\Dosage;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class OphthalmicDropsGelGlaucomaBatchSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            [
                'brand_name' => 'Aprodex',
                'generic_name' => 'Ciprofloxacin + Dexamethasone',
                'strength' => '0.3%+0.1%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Antibiotic + Corticosteroid',
            ],
            [
                'brand_name' => 'Systear',
                'generic_name' => 'Polyethylene Glycol + Propylene Glycol',
                'strength' => '0.4%+0.3%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Ocular Lubricant',
            ],
            [
                'brand_name' => 'Systear SUD',
                'generic_name' => 'Polyethylene Glycol + Propylene Glycol',
                'strength' => '0.4%+0.3%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Ocular Lubricant',
            ],
            [
                'brand_name' => 'Hypomer',
                'generic_name' => 'Hypromellose + Carbomer',
                'strength' => '0.3%+0.22%',
                'dosage_form' => 'Eye Gel',
                'category' => 'Ocular Lubricant',
            ],
            [
                'brand_name' => 'Sonex',
                'generic_name' => null,
                'strength' => null,
                'dosage_form' => 'Eye Drops',
                'category' => null,
                'notes' => 'Composition and strength were not verifiable from the submitted list. Confirm from the product pack before prescribing.',
            ],
            [
                'brand_name' => 'Sonex',
                'generic_name' => null,
                'strength' => null,
                'dosage_form' => 'Eye Ointment',
                'category' => null,
                'notes' => 'Composition and strength were not verifiable from the submitted list. Confirm from the product pack before prescribing.',
            ],
            [
                'brand_name' => 'Bepotas',
                'generic_name' => 'Bepotastine Besilate',
                'strength' => '1.5%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Anti-allergic',
            ],
            [
                'brand_name' => 'Epinast',
                'generic_name' => 'Epinastine Hydrochloride',
                'strength' => '0.05%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Anti-allergic',
            ],
            [
                'brand_name' => 'Olpadin 7',
                'generic_name' => 'Olopatadine Hydrochloride',
                'strength' => '0.7%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Anti-allergic',
            ],
            [
                'brand_name' => 'Stafen',
                'generic_name' => 'Ketotifen Fumarate',
                'strength' => '0.025%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Anti-allergic',
            ],
            [
                'brand_name' => 'Betaxol',
                'generic_name' => 'Betaxolol Hydrochloride',
                'strength' => '0.5%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Glaucoma',
            ],
            [
                'brand_name' => 'Brinzopt',
                'generic_name' => 'Brinzolamide',
                'strength' => '1%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Glaucoma',
            ],
            [
                'brand_name' => 'Avatan',
                'generic_name' => 'Travoprost',
                'strength' => '0.004%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Glaucoma',
            ],
            [
                'brand_name' => 'Taflan',
                'generic_name' => 'Tafluprost',
                'strength' => '0.0015%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Glaucoma',
            ],
            [
                'brand_name' => 'BrimoPres',
                'generic_name' => 'Brimonidine Tartrate + Timolol Maleate',
                'strength' => '0.2%+0.5%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Glaucoma',
            ],
            [
                'brand_name' => 'BNZ',
                'generic_name' => 'Brinzolamide',
                'strength' => '1%',
                'dosage_form' => 'Eye Drops',
                'category' => 'Glaucoma',
            ],
        ];

        foreach ($medicines as $medicine) {
            $notes = $medicine['notes'] ?? null;
            $dosageForm = $medicine['dosage_form'];
            unset($medicine['notes']);
            unset($medicine['dosage_form']);
            $dosageFormId = Dosage::query()->where('name', $dosageForm)->firstOrFail()->id;

            Medicine::query()->updateOrCreate(
                [
                    'brand_name' => $medicine['brand_name'],
                    'generic_name' => $medicine['generic_name'],
                    'dosage_form_id' => $dosageFormId,
                ],
                [
                    ...$medicine,
                    'name' => $medicine['brand_name'].' '.$dosageForm,
                    'category' => $medicine['category'] ?? null,
                    'route' => 'Ophthalmic',
                    'is_active' => true,
                    'notes' => $notes,
                ]
            );
        }
    }
}
