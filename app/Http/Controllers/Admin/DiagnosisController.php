<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDiagnosisRequest;
use App\Http\Requests\UpdateDiagnosisRequest;
use App\Http\Resources\DiagnosisResource;
use App\Http\Resources\MessageResource;
use App\Services\DiagnosisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DiagnosisController extends Controller
{
    public function index(DiagnosisService $service): AnonymousResourceCollection
    {
        return DiagnosisResource::collection($service->getDiagnoses());
    }

    public function store(StoreDiagnosisRequest $request, DiagnosisService $service): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = (int) $request->user()->getAuthIdentifier();

        return (new DiagnosisResource($service->createDiagnosis($data)))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $diagnosis, DiagnosisService $service): DiagnosisResource
    {
        return new DiagnosisResource($service->getDiagnosis($diagnosis));
    }

    public function update(
        UpdateDiagnosisRequest $request,
        int $diagnosis,
        DiagnosisService $service
    ): DiagnosisResource {
        return new DiagnosisResource($service->updateDiagnosis($diagnosis, $request->validated()));
    }

    public function destroy(int $diagnosis, DiagnosisService $service): MessageResource
    {
        $service->deleteDiagnosis($diagnosis);

        return new MessageResource(['message' => 'Diagnosis deleted successfully.']);
    }
}
