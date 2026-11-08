<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\AdminUserResource;
use App\Http\Resources\MessageResource;
use App\Services\UserManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function index(UserManagementService $userService): AnonymousResourceCollection
    {
        return AdminUserResource::collection($userService->getUsers());
    }

    public function show(int $user, UserManagementService $userService): AdminUserResource
    {
        return new AdminUserResource($userService->getUser($user));
    }

    public function store(StoreUserRequest $request, UserManagementService $userService): JsonResponse
    {
        return (new AdminUserResource($userService->createUser($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateUserRequest $request,
        int $user,
        UserManagementService $userService
    ): AdminUserResource {
        return new AdminUserResource(
            $userService->updateUser($user, $request->validated(), $request->user())
        );
    }

    public function destroy(Request $request, int $user, UserManagementService $userService): MessageResource
    {
        $userService->deleteUser($user, $request->user());

        return new MessageResource(['message' => 'User deleted successfully.']);
    }
}
