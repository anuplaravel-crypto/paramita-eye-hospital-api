<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrescriptionInstructionOptionRequest;
use App\Http\Requests\UpdatePrescriptionInstructionOptionRequest;
use App\Http\Resources\MessageResource;
use App\Http\Resources\PrescriptionInstructionOptionResource;
use App\Services\PrescriptionInstructionOptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PrescriptionInstructionOptionController extends Controller
{
    public function index(PrescriptionInstructionOptionService $service): AnonymousResourceCollection
    {
        return PrescriptionInstructionOptionResource::collection($service->getOptions());
    }

    public function store(
        StorePrescriptionInstructionOptionRequest $request,
        PrescriptionInstructionOptionService $service
    ): JsonResponse {
        return (new PrescriptionInstructionOptionResource($service->createOption($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $option, PrescriptionInstructionOptionService $service): PrescriptionInstructionOptionResource
    {
        return new PrescriptionInstructionOptionResource($service->getOption($option));
    }

    public function update(
        UpdatePrescriptionInstructionOptionRequest $request,
        int $option,
        PrescriptionInstructionOptionService $service
    ): PrescriptionInstructionOptionResource {
        return new PrescriptionInstructionOptionResource($service->updateOption($option, $request->validated()));
    }

    public function destroy(int $option, PrescriptionInstructionOptionService $service): MessageResource
    {
        $service->deleteOption($option);

        return new MessageResource(['message' => 'Prescription instruction option deleted successfully.']);
    }
}
