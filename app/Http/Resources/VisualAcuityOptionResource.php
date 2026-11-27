<?php

namespace App\Http\Resources;

use App\Models\VisualAcuityOption;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin VisualAcuityOption */
class VisualAcuityOptionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'eye_side' => $this->right_eye !== null ? 'right_eye' : 'left_eye',
            'value' => $this->right_eye ?? $this->left_eye,
            'label' => $this->right_eye ?? $this->left_eye,
            'right_eye' => $this->right_eye,
            'left_eye' => $this->left_eye,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
