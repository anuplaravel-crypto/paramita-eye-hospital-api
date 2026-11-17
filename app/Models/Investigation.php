<?php

namespace App\Models;

use Database\Factories\InvestigationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Investigation extends Model
{
    /** @use HasFactory<InvestigationFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    /**
     * @return HasMany<InvestigationReceiptItem, $this>
     */
    public function receiptItems(): HasMany
    {
        return $this->hasMany(InvestigationReceiptItem::class);
    }

    /** @return HasMany<InvestigationOrderItem, $this> */
    public function orderItems(): HasMany
    {
        return $this->hasMany(InvestigationOrderItem::class);
    }
}
