<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTechnicianCommissionRateRequest;
use App\Http\Requests\UpdateTechnicianCommissionRateRequest;
use App\Http\Resources\MessageResource;
use App\Http\Resources\TechnicianCommissionRateResource;
use App\Services\TechnicianCommissionRateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TechnicianCommissionRateController extends Controller
{
    public function index(TechnicianCommissionRateService $service): AnonymousResourceCollection
    {
        return TechnicianCommissionRateResource::collection($service->getRates());
    }

    public function show(int $technicianCommissionRate, TechnicianCommissionRateService $service): TechnicianCommissionRateResource
    {
        return new TechnicianCommissionRateResource($service->getRate($technicianCommissionRate));
    }

    public function store(StoreTechnicianCommissionRateRequest $request, TechnicianCommissionRateService $service): JsonResponse
    {
        return (new TechnicianCommissionRateResource($service->createRate($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateTechnicianCommissionRateRequest $request,
        int $technicianCommissionRate,
        TechnicianCommissionRateService $service
    ): TechnicianCommissionRateResource {
        return new TechnicianCommissionRateResource(
            $service->updateRate($technicianCommissionRate, $request->validated())
        );
    }

    public function destroy(int $technicianCommissionRate, TechnicianCommissionRateService $service): MessageResource
    {
        $service->deleteRate($technicianCommissionRate);

        return new MessageResource(['message' => 'Technician commission rate deleted successfully.']);
    }
}
