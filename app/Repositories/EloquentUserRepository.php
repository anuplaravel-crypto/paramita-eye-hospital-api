<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class EloquentUserRepository implements UserRepository
{
    public function all(): Collection
    {
        return User::query()
            ->with('roles')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): User
    {
        return User::query()
            ->with('roles')
            ->findOrFail($id);
    }

    public function create(array $attributes, int $roleId): User
    {
        return DB::transaction(function () use ($attributes, $roleId): User {
            $user = User::query()->create($attributes);
            $role = Role::query()
                ->where('guard_name', 'web')
                ->findOrFail($roleId);

            $user->syncRoles($role);

            return $user;
        });
    }

    public function update(User $user, array $attributes, int $roleId): User
    {
        return DB::transaction(function () use ($user, $attributes, $roleId): User {
            $user->fill($attributes)->save();
            $role = Role::query()
                ->where('guard_name', 'web')
                ->findOrFail($roleId);

            $user->syncRoles($role);

            return $user;
        });
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    public function isAdminRole(int $roleId): bool
    {
        return Role::query()
            ->where('guard_name', 'web')
            ->whereKey($roleId)
            ->where('name', 'admin')
            ->exists();
    }

    public function hasOtherActiveAdministrators(int $userId): bool
    {
        return User::query()
            ->where('id', '<>', $userId)
            ->where('is_active', true)
            ->whereHas('roles', function (Builder $query): void {
                $query->where('name', 'admin')->where('guard_name', 'web');
            })
            ->exists();
    }
}
