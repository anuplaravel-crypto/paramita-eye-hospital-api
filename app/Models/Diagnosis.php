<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diagnosis extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Eyelid',
        'Lacrimal',
        'Conjunctiva',
        'Cornea',
        'Refraction & Lens',
        'Glaucoma',
        'Uveitis',
    ];

    protected $fillable = ['category', 'name', 'description', 'sort_order', 'is_active', 'created_by'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'created_by' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
