<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvestigationOrder extends Model
{
    protected $fillable = ['consultation_id', 'ordered_at', 'valid_until', 'status', 'notes', 'created_by'];

    protected function casts(): array
    {
        return [
            'consultation_id' => 'integer',
            'ordered_at' => 'datetime',
            'valid_until' => 'date',
        ];
    }

    /** @return BelongsTo<Consultation, $this> */
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<InvestigationOrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(InvestigationOrderItem::class);
    }
}
