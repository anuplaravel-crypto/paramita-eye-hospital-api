<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

interface RoleRepository
{
    /**
     * @return Collection<int, Role>
     */
    public function all(): Collection;

    /**
     * @return Collection<int, Permission>
     */
    public function allPermissions(): Collection;

    public function findById(int $id): Role;

    /**
     * @param  array{name: string}  $attributes
     */
    public function create(array $attributes): Role;

    public function createPermission(string $name): Permission;

    /**
     * @param  array{name: string}  $attributes
     */
    public function update(Role $role, array $attributes): Role;

    public function delete(Role $role): void;

    public function hasAssignedUsers(Role $role): bool;
}
