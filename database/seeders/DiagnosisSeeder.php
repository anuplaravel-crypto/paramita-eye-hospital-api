<?php

namespace Database\Seeders;

use App\Models\Diagnosis;
use Illuminate\Database\Seeder;

class DiagnosisSeeder extends Seeder
{
    /** @return array<string, list<string>> */
    private function diagnoses(): array
    {
        return [
            'Eyelid' => [
                'Chalazion', 'Stye', 'Seborrheic keratosis', 'Nevus', 'Xanthelasma', 'Entropion', 'Ectropion',
                'Trichiasis', 'Blepharoptosis', 'Facial palsy', 'Blepharospasm', 'Blepharitis',
            ],
            'Lacrimal' => [
                'Epiphora', 'Chronic dacryocystitis', 'Acute dacryocystitis', 'Canaliculitis and punctal stenosis',
                'Lacrimal fistula', 'Lacrimal abscess', 'Lacrimal sac abscess', 'Absence of lacrimal punctum',
            ],
            'Conjunctiva' => [
                'Conjunctivitis', 'Viral conjunctivitis', 'Allergic conjunctivitis', 'Trachoma', 'Conjunctival foreign body',
                'Subconjunctival hemorrhage', 'Pterygium', 'Dry eye', 'Conjunctival tumors', 'Conjunctival cyst',
                'Conjunctival follicles', 'Conjunctival chemosis', 'Ophthalmia neonatorum', 'Conjunctival lacerations',
                'Conjunctival concretions', 'Stevens-Johnson syndrome', 'Conjunctival naevus', 'Conjunctival melanoma',
            ],
            'Cornea' => [
                'Keratitis', 'Viral keratitis', 'Keratoconus', 'Corneal dystrophy', 'Corneal abrasions', 'Corneal ulcer',
                'Micro-cornea', 'Fungal keratitis', 'Herpes simplex keratitis', 'Herpes zoster ophthalmicus',
                'Limbal keratitis', 'Bullous keratopathy', 'Arcus senilis', 'Corneal lacerations', 'SPK', 'Megalo-cornea',
                'Keratoconjunctivitis', 'Keratic precipitates', 'Corneal nebula', 'Corneal macula', 'Leucoma',
                'Adherent leucoma', 'Corneal foreign body', 'Exposure keratitis', 'Perforated corneal injury',
                'Anterior staphyloma', 'Posterior staphyloma', 'Corneal scar', 'Corneal opacities',
            ],
            'Refraction & Lens' => [
                'Myopia', 'Simple myopia', 'High myopia', 'Myopic astigmatism', 'Compound myopic astigmatism',
                'Mixed astigmatism', 'Hypermetropia', 'Simple hypermetropia', 'High hypermetropia',
                'Hypermetropic astigmatism', 'Compound hypermetropic astigmatism', 'WNL', 'Aphakia', 'Pseudophakia',
                'Anisometropia', 'Ametropia', 'Emmetropia', 'Subluxated lens', 'Subluxated IOL', 'Dislocated lens',
            ],
            'Glaucoma' => [
                'Glaucoma', 'Open-angle glaucoma', 'Angle-closure glaucoma', 'Normal-tension glaucoma',
                'Secondary glaucoma', 'Congenital glaucoma', 'POAG', 'PACG', 'Phacolytic glaucoma', 'LIG',
                'Steroid-induced glaucoma', 'NVG',
            ],
            'Uveitis' => [
                'Anterior uveitis', 'Posterior uveitis', 'Pan-uveitis', 'Anterior synechiae', 'Posterior synechiae',
            ],
        ];
    }

    public function run(): void
    {
        foreach ($this->diagnoses() as $category => $names) {
            foreach ($names as $sortOrder => $name) {
                Diagnosis::query()->firstOrCreate(
                    ['category' => $category, 'name' => $name],
                    ['sort_order' => $sortOrder, 'is_active' => true],
                );
            }
        }
    }
}
