<?php

namespace App\Models;

use Database\Factories\InvestigationReceiptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvestigationReceipt extends Model
{
    /** @use HasFactory<InvestigationReceiptFactory> */
    use HasFactory;

    protected $fillable = [
        'receipt_date',
        'investigation_type',
        'receipt_number',
        'patient_name',
        'doctor_name',
        'updated_by',
        'contact_number',
    ];

    protected function casts(): array
    {
        return [
            'receipt_date' => 'date:Y-m-d',
        ];
    }

    /**
     * @return HasMany<InvestigationReceiptItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvestigationReceiptItem::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
