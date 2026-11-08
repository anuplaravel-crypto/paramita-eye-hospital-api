<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchPrescriptionIntakesRequest;
use App\Http\Requests\StorePrescriptionIntakeRequest;
use App\Http\Requests\UpdatePrescriptionIntakeRequest;
use App\Http\Resources\MessageResource;
use App\Http\Resources\PatientResource;
use App\Http\Resources\PrescriptionIntakeResource;
use App\Services\PrescriptionIntakeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PrescriptionIntakeController extends Controller
{
    public function index(
        SearchPrescriptionIntakesRequest $request,
        PrescriptionIntakeService $service
    ): AnonymousResourceCollection {
        return PrescriptionIntakeResource::collection(
            $service->getIntakes($request->validated('search'))
        );
    }

    public function patients(
        SearchPrescriptionIntakesRequest $request,
        PrescriptionIntakeService $service
    ): AnonymousResourceCollection {
        return PatientResource::collection(
            $service->searchPatients($request->validated('search', ''))
        );
    }

    public function show(int $prescriptionIntake, PrescriptionIntakeService $service): PrescriptionIntakeResource
    {
        return new PrescriptionIntakeResource($service->getIntake($prescriptionIntake));
    }

    public function store(
        StorePrescriptionIntakeRequest $request,
        PrescriptionIntakeService $service
    ): JsonResponse {
        $intake = $service->createIntake(
            $request->validated(),
            (int) $request->user()->getAuthIdentifier()
        );

        return (new PrescriptionIntakeResource($intake))->response()->setStatusCode(201);
    }

    public function update(
        UpdatePrescriptionIntakeRequest $request,
        int $prescriptionIntake,
        PrescriptionIntakeService $service
    ): PrescriptionIntakeResource {
        return new PrescriptionIntakeResource(
            $service->updateIntake(
                $prescriptionIntake,
                $request->validated(),
                (int) $request->user()->getAuthIdentifier()
            )
        );
    }

    public function destroy(int $prescriptionIntake, PrescriptionIntakeService $service): MessageResource
    {
        $service->deleteIntake($prescriptionIntake);

        return new MessageResource(['message' => 'Prescription draft deleted successfully.']);
    }
}
