<?php

namespace App\Http\Resources;

use App\Models\PrintHeaderSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PrintHeaderSetting */
class PrintHeaderSettingResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'document_type' => $this->document_type,
            'left_title_bn' => $this->left_title_bn,
            'left_subtitle_bn' => $this->left_subtitle_bn,
            'left_details_bn' => $this->left_details_bn ?? [],
            'center_title_bn' => $this->center_title_bn,
            'center_title_en' => $this->center_title_en,
            'center_subtitle_bn' => $this->center_subtitle_bn,
            'registration_no' => $this->registration_no,
            'address_bn' => $this->address_bn,
            'opening_hours_bn' => $this->opening_hours_bn ?? [],
            'right_title_en' => $this->right_title_en,
            'right_subtitle_en' => $this->right_subtitle_en,
            'right_details_en' => $this->right_details_en ?? [],
            'contact_phone' => $this->contact_phone,
            'email' => $this->email,
            'logo_path' => $this->logo_path,
            'accent_color' => $this->accent_color,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
