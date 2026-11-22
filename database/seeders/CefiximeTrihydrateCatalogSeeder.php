<?php

namespace Database\Seeders;

use App\Models\Dosage;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class CefiximeTrihydrateCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            ['brand' => 'Cef-3', 'strength' => '200 mg', 'form' => 'Capsule', 'name' => 'Cef-3 200 mg Capsule'],
            ['brand' => 'Cef-3 DS', 'strength' => '400 mg', 'form' => 'Capsule', 'name' => 'Cef-3 DS 400 mg Capsule'],
            ['brand' => 'Cef-3', 'strength' => '100 mg/5 ml', 'form' => 'Powder for Suspension', 'name' => 'Cef-3 100 mg/5 ml Suspension'],
            ['brand' => 'Orcef', 'strength' => '200 mg', 'form' => 'Capsule', 'name' => 'Orcef 200 mg Capsule'],
            ['brand' => 'Orcef', 'strength' => '400 mg', 'form' => 'Capsule', 'name' => 'Orcef 400 mg Capsule'],
            ['brand' => 'Orcef', 'strength' => '100 mg/5 ml', 'form' => 'Powder for Suspension', 'name' => 'Orcef 100 mg/5 ml Suspension'],
            ['brand' => 'Orcef DS', 'strength' => '200 mg/5 ml', 'form' => 'Powder for Suspension', 'name' => 'Orcef DS 200 mg/5 ml Suspension'],
        ];

        foreach ($medicines as $medicine) {
            $dosageFormId = Dosage::query()->where('name', $medicine['form'])->firstOrFail()->id;
            Medicine::query()->updateOrCreate(
                [
                    'generic_name' => 'Cefixime Trihydrate',
                    'brand_name' => $medicine['brand'],
                    'strength' => $medicine['strength'],
                    'dosage_form_id' => $dosageFormId,
                ],
                [
                    'name' => $medicine['name'],
                    'category' => 'Antibiotic',
                    'route' => 'Oral',
                    'is_active' => true,
                    'notes' => null,
                ]
            );
        }
    }
}
