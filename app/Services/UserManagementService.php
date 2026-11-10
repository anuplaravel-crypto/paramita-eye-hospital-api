<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class UserManagementService
{
    public function __construct(private UserRepository $userRepository) {}

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->userRepository->all();
    }

    public function getUser(int $id): User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * @param  array{name: string, email: string, password: string, phone?: ?string, specialty?: ?string, qualifications?: ?string, bmdc_registration_number?: ?string, years_of_experience?: ?int, type?: ?string, role_id: int|string, is_active?: bool}  $data
     */
    public function createUser(array $data): User
    {
        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'phone' => $data['phone'] ?? null,
            'specialty' => $data['specialty'] ?? null,
            'qualifications' => $data['qualifications'] ?? null,
            'bmdc_registration_number' => $data['bmdc_registration_number'] ?? null,
            'years_of_experience' => $data['years_of_experience'] ?? null,
            'type' => $data['type'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ], (int) $data['role_id']);

        return $this->userRepository->findById($user->id);
    }

    /**
     * @param  array{name: string, email: string, password?: ?string, phone?: ?string, specialty?: ?string, qualifications?: ?string, bmdc_registration_number?: ?string, years_of_experience?: ?int, type?: ?string, role_id: int|string, is_active?: bool}  $data
     */
    public function updateUser(int $id, array $data, User $actor): User
    {
        $user = $this->userRepository->findById($id);
        $roleId = (int) $data['role_id'];
        $isActive = $data['is_active'] ?? $user->is_active;

        if ($user->is($actor) && (! $this->userRepository->isAdminRole($roleId) || ! $isActive)) {
            throw ValidationException::withMessages([
                'role_id' => 'You cannot remove your own admin access or deactivate your account.',
            ]);
        }

        $removesLastActiveAdmin = $user->is_active
            && $user->hasRole('admin')
            && (! $this->userRepository->isAdminRole($roleId) || ! $isActive)
            && ! $this->userRepository->hasOtherActiveAdministrators($user->id);

        if ($removesLastActiveAdmin) {
            throw ValidationException::withMessages([
                'role_id' => 'The last active administrator cannot be demoted or deactivated.',
            ]);
        }

        $attributes = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'specialty' => $data['specialty'] ?? $user->specialty,
            'qualifications' => $data['qualifications'] ?? $user->qualifications,
            'bmdc_registration_number' => $data['bmdc_registration_number'] ?? $user->bmdc_registration_number,
            'years_of_experience' => $data['years_of_experience'] ?? $user->years_of_experience,
            'type' => $data['type'] ?? $user->type,
            'is_active' => $isActive,
        ];

        if (! empty($data['password'])) {
            $attributes['password'] = $data['password'];
        }

        $this->userRepository->update($user, $attributes, $roleId);

        return $this->userRepository->findById($id);
    }

    public function deleteUser(int $id, User $actor): void
    {
        $user = $this->userRepository->findById($id);

        if ($user->is($actor)) {
            throw ValidationException::withMessages([
                'user' => 'You cannot delete your own account.',
            ]);
        }

        if ($user->is_active && $user->hasRole('admin') && ! $this->userRepository->hasOtherActiveAdministrators($user->id)) {
            throw ValidationException::withMessages([
                'user' => 'The last active administrator cannot be deleted.',
            ]);
        }

        $this->userRepository->delete($user);
    }
}
