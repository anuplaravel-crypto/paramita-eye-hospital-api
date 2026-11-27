<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisualAcuityOption extends Model
{
    protected $fillable = ['right_eye', 'left_eye', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
