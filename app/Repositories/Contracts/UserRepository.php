<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Support\Collection;

interface UserRepository
{
    /**
     * @return Collection<int, User>
     */
    public function all(): Collection;

    public function findById(int $id): User;

    /**
     * @param  array{name: string, email: string, password: string, phone?: ?string, is_active: bool}  $attributes
     */
    public function create(array $attributes, int $roleId): User;

    /**
     * @param  array{name: string, email: string, password?: ?string, phone?: ?string, is_active?: bool}  $attributes
     */
    public function update(User $user, array $attributes, int $roleId): User;

    public function delete(User $user): void;

    public function isAdminRole(int $roleId): bool;

    public function hasOtherActiveAdministrators(int $userId): bool;
}
