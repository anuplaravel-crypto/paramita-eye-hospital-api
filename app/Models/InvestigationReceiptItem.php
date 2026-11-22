<?php

namespace App\Models;

use Database\Factories\InvestigationReceiptItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InvestigationReceiptItem extends Model
{
    /** @use HasFactory<InvestigationReceiptItemFactory> */
    use HasFactory;

    protected $fillable = [
        'investigation_receipt_id',
        'investigation_id',
        'price',
        'discount',
        'customer_requested_discount',
        'agent_commission',
        'doctor_commission',
        'investigation_done_by_user_id',
        'investigation_order_item_id',
        'status',
        'cancelled_at',
        'cancelled_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount' => 'decimal:2',
            'customer_requested_discount' => 'decimal:2',
            'agent_commission' => 'decimal:2',
            'doctor_commission' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<InvestigationReceipt, $this>
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(InvestigationReceipt::class, 'investigation_receipt_id');
    }

    /**
     * @return BelongsTo<Investigation, $this>
     */
    public function investigation(): BelongsTo
    {
        return $this->belongsTo(Investigation::class);
    }

    /** @return HasOne<TechnicianCommission, $this> */
    public function technicianCommission(): HasOne
    {
        return $this->hasOne(TechnicianCommission::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function investigationDoneBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'investigation_done_by_user_id');
    }

    /** @return BelongsTo<InvestigationOrderItem, $this> */
    public function investigationOrderItem(): BelongsTo
    {
        return $this->belongsTo(InvestigationOrderItem::class, 'investigation_order_item_id');
    }
}
