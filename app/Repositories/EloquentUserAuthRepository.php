<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserAuthRepository;

class EloquentUserAuthRepository implements UserAuthRepository
{
    public function findByEmailForAuthentication(string $email): ?User
    {
        return User::query()
            ->with(['roles.permissions', 'permissions'])
            ->where('email', $email)
            ->first();
    }

    public function recordLogin(User $user, ?string $ipAddress): void
    {
        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $ipAddress,
        ])->save();
    }

    public function createToken(User $user): string
    {
        return $user->createToken('auth-token')->plainTextToken;
    }

    public function loadAccessControl(User $user): User
    {
        return $user->loadMissing(['roles.permissions', 'permissions']);
    }

    public function revokeCurrentToken(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }
}
