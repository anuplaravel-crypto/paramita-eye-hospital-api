<?php

namespace App\Models;

use Database\Factories\TechnicianCommissionRateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TechnicianCommissionRate extends Model
{
    /** @use HasFactory<TechnicianCommissionRateFactory> */
    use HasFactory;

    protected $fillable = [
        'investigation_id',
        'commission_amount',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'commission_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Investigation, $this> */
    public function investigation(): BelongsTo
    {
        return $this->belongsTo(Investigation::class);
    }

    /** @return HasMany<TechnicianCommission, $this> */
    public function commissions(): HasMany
    {
        return $this->hasMany(TechnicianCommission::class);
    }
}
