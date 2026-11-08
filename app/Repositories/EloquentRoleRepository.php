<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\RoleRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class EloquentRoleRepository implements RoleRepository
{
    public function all(): Collection
    {
        return $this->roleQuery()
            ->orderBy('name')
            ->get();
    }

    public function allPermissions(): Collection
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): Role
    {
        return $this->roleQuery()->findOrFail($id);
    }

    public function create(array $attributes): Role
    {
        return Role::query()->create($attributes);
    }

    public function createPermission(string $name): Permission
    {
        return Permission::query()->create([
            'name' => $name,
            'guard_name' => 'web',
        ]);
    }

    public function update(Role $role, array $attributes): Role
    {
        $role->fill($attributes)->save();

        return $role;
    }

    public function delete(Role $role): void
    {
        $role->delete();
    }

    public function hasAssignedUsers(Role $role): bool
    {
        $pivotTable = config('permission.table_names.model_has_roles');
        $rolePivotKey = config('permission.column_names.role_pivot_key') ?? 'role_id';

        return DB::table($pivotTable)
            ->where($rolePivotKey, $role->getKey())
            ->where('model_type', (new User)->getMorphClass())
            ->exists();
    }

    /**
     * @return Builder<Role>
     */
    private function roleQuery(): Builder
    {
        $pivotTable = config('permission.table_names.model_has_roles');
        $rolePivotKey = config('permission.column_names.role_pivot_key') ?? 'role_id';
        $modelMorphKey = config('permission.column_names.model_morph_key', 'model_id');
        $roleTable = (new Role)->getTable();
        $userMorphClass = (new User)->getMorphClass();

        return Role::query()
            ->select($roleTable.'.*')
            ->with('permissions')
            ->selectSub(
                DB::table($pivotTable)
                    ->selectRaw('COUNT(*)')
                    ->whereColumn($pivotTable.'.'.$rolePivotKey, $roleTable.'.id')
                    ->where($pivotTable.'.model_type', $userMorphClass)
                    ->whereNotNull($pivotTable.'.'.$modelMorphKey),
                'users_count'
            );
    }
}
