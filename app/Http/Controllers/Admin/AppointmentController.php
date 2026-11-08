<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchAppointmentsRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\MessageResource;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AppointmentController extends Controller
{
    public function index(SearchAppointmentsRequest $request, AppointmentService $service): AnonymousResourceCollection
    {
        return AppointmentResource::collection($service->getStaffAppointments($request->validated('search')));
    }

    public function show(int $serialNumber, AppointmentService $service): AppointmentResource
    {
        return new AppointmentResource($service->getAppointment($serialNumber));
    }

    public function store(StoreAppointmentRequest $request, AppointmentService $service): JsonResponse
    {
        return (new AppointmentResource($service->createAppointment(
            $request->validated(),
            (int) $request->user()->getAuthIdentifier()
        )))->response()->setStatusCode(201);
    }

    public function update(
        UpdateAppointmentRequest $request,
        int $serialNumber,
        AppointmentService $service
    ): AppointmentResource {
        return new AppointmentResource($service->updateAppointment(
            $serialNumber,
            $request->validated(),
            (int) $request->user()->getAuthIdentifier()
        ));
    }

    public function destroy(int $serialNumber, AppointmentService $service): MessageResource
    {
        $service->deleteAppointment($serialNumber);

        return new MessageResource(['message' => 'Appointment deleted successfully.']);
    }
}
