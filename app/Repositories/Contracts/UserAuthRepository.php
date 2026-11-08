<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserAuthRepository
{
    public function findByEmailForAuthentication(string $email): ?User;

    public function recordLogin(User $user, ?string $ipAddress): void;

    public function createToken(User $user): string;

    public function loadAccessControl(User $user): User;

    public function revokeCurrentToken(User $user): void;
}
