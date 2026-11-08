<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\MessageResource;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\RoleResource;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoleController extends Controller
{
    public function index(RoleService $roleService): AnonymousResourceCollection
    {
        return RoleResource::collection($roleService->getRoles());
    }

    public function permissions(RoleService $roleService): AnonymousResourceCollection
    {
        return PermissionResource::collection($roleService->getPermissions());
    }

    public function storePermission(StorePermissionRequest $request, RoleService $roleService): JsonResponse
    {
        $data = $request->validated();
        $permission = $roleService->createPermission($data['name']);

        return (new PermissionResource($permission))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $role, RoleService $roleService): RoleResource
    {
        return new RoleResource($roleService->getRole($role));
    }

    public function store(StoreRoleRequest $request, RoleService $roleService): JsonResponse
    {
        return (new RoleResource($roleService->createRole($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateRoleRequest $request, int $role, RoleService $roleService): RoleResource
    {
        return new RoleResource($roleService->updateRole($role, $request->validated()));
    }

    public function destroy(int $role, RoleService $roleService): MessageResource
    {
        $roleService->deleteRole($role);

        return new MessageResource(['message' => 'Role deleted successfully.']);
    }
}
