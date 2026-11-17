<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionItem extends Model
{
    protected $fillable = [
        'prescription_id', 'medicine_id', 'medicine_name', 'strength', 'dosage_form',
        'route', 'dose', 'frequency', 'duration', 'quantity', 'eye_side', 'instructions', 'sort_order',
        'status', 'cancelled_at', 'cancelled_by_user_id', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'prescription_id' => 'integer',
            'medicine_id' => 'integer',
            'quantity' => 'decimal:2',
            'sort_order' => 'integer',
            'cancelled_at' => 'datetime',
            'cancelled_by_user_id' => 'integer',
        ];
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
}
