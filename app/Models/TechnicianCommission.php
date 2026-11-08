<?php

namespace App\Models;

use Database\Factories\TechnicianCommissionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TechnicianCommission extends Model
{
    /** @use HasFactory<TechnicianCommissionFactory> */
    use HasFactory;

    protected $fillable = [
        'investigation_receipt_item_id',
        'technician_id',
        'technician_name',
        'investigation_id',
        'investigation_name',
        'technician_commission_rate_id',
        'commission_amount',
        'status',
        'paid_at',
        'paid_by_user_id',
        'payment_reference',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'commission_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<InvestigationReceiptItem, $this> */
    public function receiptItem(): BelongsTo
    {
        return $this->belongsTo(InvestigationReceiptItem::class, 'investigation_receipt_item_id');
    }

    /** @return BelongsTo<User, $this> */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /** @return BelongsTo<Investigation, $this> */
    public function investigation(): BelongsTo
    {
        return $this->belongsTo(Investigation::class);
    }

    /** @return BelongsTo<TechnicianCommissionRate, $this> */
    public function rate(): BelongsTo
    {
        return $this->belongsTo(TechnicianCommissionRate::class, 'technician_commission_rate_id');
    }

    /** @return BelongsTo<User, $this> */
    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by_user_id');
    }
}
