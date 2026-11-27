<?php

namespace Database\Seeders;

use App\Models\VisualAcuityOption;
use Illuminate\Database\Seeder;

class VisualAcuityOptionSeeder extends Seeder
{
    /**
     * Seed the visual acuity options used in doctor consultations.
     */
    public function run(): void
    {
        $values = ['6/3', '6/4', '6/5', '6/6', '6/9', '6/12', '6/18', '6/24', '6/36', '6/60', '6/120', 'CF', 'HM', 'LP', 'NLP'];
        $eyeSides = ['right_eye', 'left_eye'];

        foreach ($eyeSides as $eyeSide) {
            foreach ($values as $sortOrder => $value) {
                VisualAcuityOption::query()->updateOrCreate(
                    [$eyeSide => $value],
                    [
                        'right_eye' => $eyeSide === 'right_eye' ? $value : null,
                        'left_eye' => $eyeSide === 'left_eye' ? $value : null,
                        'sort_order' => $sortOrder,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
