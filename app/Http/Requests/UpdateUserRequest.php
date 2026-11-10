<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UpdateUserRequest extends FormRequest
{
    private ?bool $doctorRoleSelected = null;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $userId = (int) $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => ['sometimes', 'nullable', 'string', 'min:8', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'specialty' => ['nullable', Rule::requiredIf(fn (): bool => $this->isDoctorRole()), 'string', 'max:255'],
            'qualifications' => ['nullable', Rule::requiredIf(fn (): bool => $this->isDoctorRole()), 'string', 'max:5000'],
            'bmdc_registration_number' => ['nullable', Rule::requiredIf(fn (): bool => $this->isDoctorRole()), 'string', 'max:100'],
            'years_of_experience' => ['nullable', Rule::requiredIf(fn (): bool => $this->isDoctorRole()), 'integer', 'min:0', 'max:100'],
            'type' => ['nullable', Rule::requiredIf(fn (): bool => $this->isDoctorRole()), Rule::in(['indoor', 'outdoor'])],
            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')->where('guard_name', 'web'),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    private function isDoctorRole(): bool
    {
        return $this->doctorRoleSelected ??= Role::query()
            ->whereKey($this->input('role_id'))
            ->where('guard_name', 'web')
            ->where('name', 'doctor')
            ->exists();
    }
}
