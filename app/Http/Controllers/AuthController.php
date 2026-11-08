<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\AuthSessionResource;
use App\Http\Resources\MessageResource;
use App\Http\Resources\UserProfileResource;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(LoginRequest $request, AuthService $authService): AuthSessionResource
    {
        $session = $authService->login($request->validated(), $request->ip());

        return new AuthSessionResource($session);
    }

    public function me(Request $request, AuthService $authService): UserProfileResource
    {
        /** @var User $user */
        $user = $authService->profile($request->user());

        return new UserProfileResource($user);
    }

    public function logout(Request $request, AuthService $authService): MessageResource
    {
        $authService->logout($request->user());

        return new MessageResource(['message' => 'You have been signed out successfully.']);
    }
}
