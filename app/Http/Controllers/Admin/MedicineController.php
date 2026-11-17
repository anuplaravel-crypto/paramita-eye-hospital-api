<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexMedicineRequest;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Requests\UpdateMedicineRequest;
use App\Http\Resources\MedicineResource;
use App\Http\Resources\MessageResource;
use App\Services\MedicineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MedicineController extends Controller
{
    public function index(IndexMedicineRequest $request, MedicineService $medicineService): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $isActive = array_key_exists('is_active', $filters) && $filters['is_active'] !== null
            ? $request->boolean('is_active')
            : null;

        return MedicineResource::collection(
            $medicineService->getMedicines($filters['search'] ?? null, $isActive)
        );
    }

    public function show(int $medicine, MedicineService $medicineService): MedicineResource
    {
        return new MedicineResource($medicineService->getMedicine($medicine));
    }

    public function store(StoreMedicineRequest $request, MedicineService $medicineService): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        return (new MedicineResource($medicineService->createMedicine($data)))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateMedicineRequest $request,
        int $medicine,
        MedicineService $medicineService
    ): MedicineResource {
        return new MedicineResource($medicineService->updateMedicine($medicine, $request->validated()));
    }

    public function destroy(int $medicine, MedicineService $medicineService): MessageResource
    {
        $medicineService->deactivateMedicine($medicine);

        return new MessageResource(['message' => 'Medicine deactivated successfully.']);
    }
}
