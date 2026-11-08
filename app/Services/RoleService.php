<?php

namespace App\Services;

use App\Repositories\Contracts\RoleRepository;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function __construct(private RoleRepository $roleRepository) {}

    /**
     * @return Collection<int, Role>
     */
    public function getRoles(): Collection
    {
        return $this->roleRepository->all();
    }

    /**
     * @return Collection<int, Permission>
     */
    public function getPermissions(): Collection
    {
        return $this->roleRepository->allPermissions();
    }

    public function createPermission(string $name): Permission
    {
        return $this->roleRepository->createPermission($name);
    }

    public function getRole(int $id): Role
    {
        return $this->roleRepository->findById($id);
    }

    /**
     * @param  array{name: string, permissions?: list<string>}  $data
     */
    public function createRole(array $data): Role
    {
        $role = $this->roleRepository->create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        return $this->roleRepository->findById($role->id);
    }

    /**
     * @param  array{name: string, permissions?: list<string>}  $data
     */
    public function updateRole(int $id, array $data): Role
    {
        $role = $this->roleRepository->findById($id);
        $this->ensureRoleIsEditable($role);

        $role = $this->roleRepository->update($role, [
            'name' => $data['name'],
        ]);

        if (array_key_exists('permissions', $data)) {
            $role->syncPermissions($data['permissions']);
        }

        return $this->roleRepository->findById($role->id);
    }

    public function deleteRole(int $id): void
    {
        $role = $this->roleRepository->findById($id);
        $this->ensureRoleIsEditable($role);

        if ($this->roleRepository->hasAssignedUsers($role)) {
            throw ValidationException::withMessages([
                'role' => 'This role is assigned to users and cannot be deleted.',
            ]);
        }

        $this->roleRepository->delete($role);
    }

    private function ensureRoleIsEditable(Role $role): void
    {
        if ($role->name === 'admin') {
            throw ValidationException::withMessages([
                'role' => 'The admin role cannot be changed or deleted.',
            ]);
        }
    }
}
