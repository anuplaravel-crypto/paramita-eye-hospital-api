<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InvestigationOrderItem extends Model
{
    protected $fillable = [
        'investigation_order_id', 'investigation_id', 'price', 'doctor_discount',
        'status', 'cancelled_at', 'cancelled_by_user_id', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'investigation_order_id' => 'integer',
            'investigation_id' => 'integer',
            'price' => 'decimal:2',
            'doctor_discount' => 'decimal:2',
            'cancelled_at' => 'datetime',
            'cancelled_by_user_id' => 'integer',
        ];
    }

    /** @return BelongsTo<InvestigationOrder, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(InvestigationOrder::class, 'investigation_order_id');
    }

    /** @return BelongsTo<Investigation, $this> */
    public function investigation(): BelongsTo
    {
        return $this->belongsTo(Investigation::class);
    }

    /** @return BelongsTo<User, $this> */
    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by_user_id');
    }

    /** @return HasOne<InvestigationReceiptItem, $this> */
    public function receiptItem(): HasOne
    {
        return $this->hasOne(InvestigationReceiptItem::class, 'investigation_order_item_id');
    }
}
