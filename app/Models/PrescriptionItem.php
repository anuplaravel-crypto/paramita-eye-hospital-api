<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionItem extends Model
{
    protected $fillable = [
        'prescription_id', 'medicine_id', 'dosage_form_id', 'medicine_name', 'strength',
        'route', 'dose', 'frequency', 'duration', 'meal_timing', 'quantity', 'eye_side', 'instructions', 'advice', 'next_visit', 'sort_order',
        'status', 'cancelled_at', 'cancelled_by_user_id', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'prescription_id' => 'integer',
            'medicine_id' => 'integer',
            'quantity' => 'decimal:2',
            'advice' => 'array',
            'sort_order' => 'integer',
            'cancelled_at' => 'datetime',
            'cancelled_by_user_id' => 'integer',
        ];
    }

    protected $appends = ['dosage_form'];

    public function getDosageFormAttribute(): ?string
    {
        return $this->getRelationValue('dosageForm')?->name;
    }

    /** @return BelongsTo<Prescription, $this> */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    /** @return BelongsTo<Medicine, $this> */
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    /** @return BelongsTo<Dosage, $this> */
    public function dosageForm(): BelongsTo
    {
        return $this->belongsTo(Dosage::class, 'dosage_form_id');
    }
}
