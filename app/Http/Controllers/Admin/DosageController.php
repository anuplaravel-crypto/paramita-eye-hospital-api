<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDosageRequest;
use App\Http\Requests\UpdateDosageRequest;
use App\Http\Resources\DosageResource;
use App\Http\Resources\MessageResource;
use App\Services\DosageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DosageController extends Controller
{
    public function index(DosageService $dosageService): AnonymousResourceCollection
    {
        return DosageResource::collection($dosageService->getDosages());
    }

    public function store(StoreDosageRequest $request, DosageService $dosageService): JsonResponse
    {
        return (new DosageResource($dosageService->createDosage($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $dosage, DosageService $dosageService): DosageResource
    {
        return new DosageResource($dosageService->getDosage($dosage));
    }

    public function update(
        UpdateDosageRequest $request,
        int $dosage,
        DosageService $dosageService
    ): DosageResource {
        return new DosageResource($dosageService->updateDosage($dosage, $request->validated()));
    }

    public function destroy(int $dosage, DosageService $dosageService): MessageResource
    {
        $dosageService->deleteDosage($dosage);

        return new MessageResource(['message' => 'Dosage form deleted successfully.']);
    }
}
