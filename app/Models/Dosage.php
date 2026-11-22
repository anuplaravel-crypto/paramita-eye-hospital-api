<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosage extends Model
{
    protected $fillable = ['name', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** @return HasMany<Medicine, $this> */
    public function medicines(): HasMany
    {
        return $this->hasMany(Medicine::class, 'dosage_form_id');
    }

    /** @return HasMany<PrescriptionInstructionOption, $this> */
    public function prescriptionInstructionOptions(): HasMany
    {
        return $this->hasMany(PrescriptionInstructionOption::class, 'dosage_form_id');
    }
}
