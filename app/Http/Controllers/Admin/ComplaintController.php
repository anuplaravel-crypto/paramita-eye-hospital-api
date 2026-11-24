<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateComplaintRequest;
use App\Http\Resources\ComplaintResource;
use App\Http\Resources\MessageResource;
use App\Services\ComplaintService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ComplaintController extends Controller
{
    public function index(ComplaintService $complaintService): AnonymousResourceCollection
    {
        return ComplaintResource::collection($complaintService->getComplaints());
    }

    public function store(StoreComplaintRequest $request, ComplaintService $complaintService): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = (int) $request->user()->getAuthIdentifier();

        return (new ComplaintResource($complaintService->createComplaint($data)))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $complaint, ComplaintService $complaintService): ComplaintResource
    {
        return new ComplaintResource($complaintService->getComplaint($complaint));
    }

    public function update(
        UpdateComplaintRequest $request,
        int $complaint,
        ComplaintService $complaintService
    ): ComplaintResource {
        return new ComplaintResource($complaintService->updateComplaint($complaint, $request->validated()));
    }

    public function destroy(int $complaint, ComplaintService $complaintService): MessageResource
    {
        $complaintService->deleteComplaint($complaint);

        return new MessageResource(['message' => 'Complaint deleted successfully.']);
    }
}
