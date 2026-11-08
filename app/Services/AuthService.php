<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserAuthRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(private readonly UserAuthRepository $users) {}

    /** @param array{email: string, password: string} $credentials
     * @return array{user: User, token: string}
     */
    public function login(array $credentials, ?string $ipAddress): array
    {
        $user = $this->users->findByEmailForAuthentication($credentials['email']);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The email address or password is incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account is inactive. Please contact the administrator.'],
            ]);
        }

        $this->users->recordLogin($user, $ipAddress);

        return [
            'user' => $user,
            'token' => $this->users->createToken($user),
        ];
    }

    public function profile(User $user): User
    {
        return $this->users->loadAccessControl($user);
    }

    public function logout(User $user): void
    {
        $this->users->revokeCurrentToken($user);
    }
}
