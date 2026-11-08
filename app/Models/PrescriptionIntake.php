<?php

namespace App\Models;

use Database\Factories\PrescriptionIntakeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrescriptionIntake extends Model
{
    /** @use HasFactory<PrescriptionIntakeFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id', 'patient_name', 'patient_age', 'patient_gender', 'patient_phone',
        'status', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return ['patient_age' => 'integer'];
    }

    /** @return BelongsTo<Patient, $this> */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return BelongsTo<User, $this> */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
