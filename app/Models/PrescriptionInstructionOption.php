<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionInstructionOption extends Model
{
    protected $fillable = [
        'dosage_form_id',
        'route',
        'option_type',
        'dose',
        'frequency',
        'duration',
        'instruction',
        'meal_timing',
        'advice',
        'advice_hash',
        'next_visit',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'dosage_form_id' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Dosage, $this> */
    public function dosageForm(): BelongsTo
    {
        return $this->belongsTo(Dosage::class, 'dosage_form_id');
    }
}
