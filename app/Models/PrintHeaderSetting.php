<?php

namespace App\Models;

use Database\Factories\PrintHeaderSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintHeaderSetting extends Model
{
    /** @use HasFactory<PrintHeaderSettingFactory> */
    use HasFactory;

    protected $fillable = [
        'document_type',
        'left_title_bn',
        'left_subtitle_bn',
        'left_details_bn',
        'center_title_bn',
        'center_title_en',
        'center_subtitle_bn',
        'registration_no',
        'address_bn',
        'opening_hours_bn',
        'right_title_en',
        'right_subtitle_en',
        'right_details_en',
        'contact_phone',
        'email',
        'logo_path',
        'accent_color',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'left_details_bn' => 'array',
            'opening_hours_bn' => 'array',
            'right_details_en' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
