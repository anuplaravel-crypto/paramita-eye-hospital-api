<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $fillable = [
        'name',
        'generic_name',
        'brand_name',
        'strength',
        'dosage_form_id',
        'category',
        'route',
        'is_active',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_by' => 'integer',
        ];
    }

    protected $appends = ['dosage_form'];

    public function getDosageFormAttribute(): ?string
    {
        return $this->getRelationValue('dosageForm')?->name;
    }

    /** @return BelongsTo<Dosage, $this> */
    public function dosageForm(): BelongsTo
    {
        return $this->belongsTo(Dosage::class, 'dosage_form_id');
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<PrescriptionItem, $this> */
    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }
}
