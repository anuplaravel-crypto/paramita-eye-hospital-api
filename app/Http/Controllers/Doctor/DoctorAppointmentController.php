<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchMyAppointmentsRequest;
use App\Http\Requests\StartAppointmentPrescriptionRequest;
use App\Http\Resources\AppointmentResource;
use App\Services\AppointmentService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DoctorAppointmentController extends Controller
{
    public function index(SearchMyAppointmentsRequest $request, AppointmentService $service): AnonymousResourceCollection
    {
        return AppointmentResource::collection($service->getDoctorAppointments(
            (int) $request->user()->getAuthIdentifier(),
            $request->validated('search')
        ));
    }

    public function show(int $serialNumber, SearchMyAppointmentsRequest $request, AppointmentService $service): AppointmentResource
    {
        $appointment = $service->getDoctorAppointmentWithHistory(
            $serialNumber,
            (int) $request->user()->getAuthIdentifier()
        );

        return new AppointmentResource($appointment->load([
            'consultation.prescriptions.items.medicine',
            'consultation.investigationOrders.items.investigation',
            'consultation.investigationOrders.items.receiptItem',
        ]));
    }

    public function startPrescription(
        int $serialNumber,
        StartAppointmentPrescriptionRequest $request,
        AppointmentService $service
    ): AppointmentResource {
        return new AppointmentResource($service->startPrescription(
            $serialNumber,
            (int) $request->user()->getAuthIdentifier()
        ));
    }
}
