<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvestigationRequest;
use App\Http\Requests\UpdateInvestigationRequest;
use App\Http\Resources\InvestigationResource;
use App\Http\Resources\MessageResource;
use App\Services\InvestigationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InvestigationController extends Controller
{
    public function index(InvestigationService $investigationService): AnonymousResourceCollection
    {
        return InvestigationResource::collection($investigationService->getInvestigations());
    }

    public function show(int $investigation, InvestigationService $investigationService): InvestigationResource
    {
        return new InvestigationResource($investigationService->getInvestigation($investigation));
    }

    public function store(
        StoreInvestigationRequest $request,
        InvestigationService $investigationService
    ): JsonResponse {
        return (new InvestigationResource($investigationService->createInvestigation($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateInvestigationRequest $request,
        int $investigation,
        InvestigationService $investigationService
    ): InvestigationResource {
        return new InvestigationResource(
            $investigationService->updateInvestigation($investigation, $request->validated())
        );
    }

    public function destroy(int $investigation, InvestigationService $investigationService): MessageResource
    {
        $investigationService->deleteInvestigation($investigation);

        return new MessageResource(['message' => 'Investigation deleted successfully.']);
    }
}
