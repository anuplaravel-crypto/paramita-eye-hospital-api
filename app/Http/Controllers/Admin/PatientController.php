<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexPatientRequest;
use App\Http\Requests\SearchAppointmentPatientsRequest;
use App\Http\Resources\PatientResource;
use App\Services\PatientService;
use App\Services\PrescriptionIntakeService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientController extends Controller
{
    public function index(
        IndexPatientRequest $request,
        PrescriptionIntakeService $prescriptionIntakeService
    ): AnonymousResourceCollection {
        return PatientResource::collection(
            $prescriptionIntakeService->getPatients(
                $request->validated('search'),
                (int) $request->validated('per_page', 25)
            )
        );
    }

    public function searchForAppointment(
        SearchAppointmentPatientsRequest $request,
        PatientService $patientService
    ): AnonymousResourceCollection {
        return PatientResource::collection($patientService->search($request->validated('search')));
    }
}
