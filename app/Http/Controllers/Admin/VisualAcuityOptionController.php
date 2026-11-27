<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisualAcuityOptionRequest;
use App\Http\Requests\UpdateVisualAcuityOptionRequest;
use App\Http\Resources\MessageResource;
use App\Http\Resources\VisualAcuityOptionResource;
use App\Services\VisualAcuityOptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VisualAcuityOptionController extends Controller
{
    public function index(VisualAcuityOptionService $service): AnonymousResourceCollection
    {
        return VisualAcuityOptionResource::collection($service->getOptions());
    }

    public function store(StoreVisualAcuityOptionRequest $request, VisualAcuityOptionService $service): JsonResponse
    {
        return (new VisualAcuityOptionResource($service->createOption($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $visualAcuityOption, VisualAcuityOptionService $service): VisualAcuityOptionResource
    {
        return new VisualAcuityOptionResource($service->getOption($visualAcuityOption));
    }

    public function update(
        UpdateVisualAcuityOptionRequest $request,
        int $visualAcuityOption,
        VisualAcuityOptionService $service
    ): VisualAcuityOptionResource {
        return new VisualAcuityOptionResource($service->updateOption($visualAcuityOption, $request->validated()));
    }

    public function destroy(int $visualAcuityOption, VisualAcuityOptionService $service): MessageResource
    {
        $service->deleteOption($visualAcuityOption);

        return new MessageResource(['message' => 'Visual acuity option deleted successfully.']);
    }
}
