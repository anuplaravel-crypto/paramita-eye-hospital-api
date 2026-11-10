<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class AdminUserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $role = $this->roles->first();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'specialty' => $this->specialty,
            'qualifications' => $this->qualifications,
            'bmdc_registration_number' => $this->bmdc_registration_number,
            'years_of_experience' => $this->years_of_experience,
            'type' => $this->type,
            'is_active' => $this->is_active,
            'role' => $role === null ? null : [
                'id' => $role->id,
                'name' => $role->name,
            ],
        ];
    }
}
