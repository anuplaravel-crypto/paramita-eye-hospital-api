<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveConsultationRequest;
use App\Http\Requests\SaveInvestigationOrderRequest;
use App\Http\Requests\SavePrescriptionRequest;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\MedicineResource;
use App\Models\Appointment;
use App\Models\Complaint;
use App\Models\Dosage;
use App\Models\Investigation;
use App\Models\Medicine;
use App\Models\PrescriptionInstructionOption;
use App\Services\DoctorClinicalRecordService;
use App\Services\MedicineService;
use Illuminate\Http\JsonResponse;

class DoctorClinicalRecordController extends Controller
{
    public function catalogs(): JsonResponse
    {
        return response()->json([
            'data' => [
                'complaints' => Complaint::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'name']),
                'medicines' => Medicine::query()
                    ->where('is_active', true)
                    ->with('dosageForm:id,name')
                    ->orderBy('name')
                    ->get(['id', 'name', 'generic_name', 'brand_name', 'strength', 'dosage_form_id', 'route']),
                'dosages' => Dosage::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'name']),
                'prescription_instruction_options' => PrescriptionInstructionOption::query()
                    ->where('is_active', true)
                    ->whereIn('option_type', ['dose', 'frequency', 'duration', 'meal_timing', 'advice'])
                    ->orderBy('option_type')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(['id', 'option_type', 'dosage_form_id', 'route', 'dose', 'frequency', 'duration', 'meal_timing', 'advice']),
                'investigations' => Investigation::query()
                    ->orderBy('name')
                    ->get(['id', 'name', 'price']),
            ],
        ]);
    }

    public function storeMedicine(StoreMedicineRequest $request, MedicineService $medicineService): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = (int) $request->user()->getAuthIdentifier();
        $data['is_active'] = true;

        return (new MedicineResource($medicineService->createMedicine($data)))
            ->response()
            ->setStatusCode(201);
    }

    public function saveConsultation(
        SaveConsultationRequest $request,
        int $serialNumber,
        DoctorClinicalRecordService $service
    ): AppointmentResource {
        $appointment = $service->saveConsultation(
            $serialNumber,
            (int) $request->user()->getAuthIdentifier(),
            $request->validated()
        );

        return $this->resourceWithClinicalData($appointment);
    }

    public function savePrescription(
        SavePrescriptionRequest $request,
        int $serialNumber,
        DoctorClinicalRecordService $service
    ): AppointmentResource {
        $appointment = $service->savePrescription(
            $serialNumber,
            (int) $request->user()->getAuthIdentifier(),
            $request->validated()
        );

        return $this->resourceWithClinicalData($appointment);
    }

    public function saveInvestigationOrder(
        SaveInvestigationOrderRequest $request,
        int $serialNumber,
        DoctorClinicalRecordService $service
    ): AppointmentResource {
        $appointment = $service->saveInvestigationOrder(
            $serialNumber,
            (int) $request->user()->getAuthIdentifier(),
            $request->validated()
        );

        return $this->resourceWithClinicalData($appointment);
    }

    private function resourceWithClinicalData(
        Appointment $appointment
    ): AppointmentResource {
        return new AppointmentResource($appointment->load([
            'doctor:id,name',
            'consultation.prescriptions.items.medicine',
            'consultation.prescriptions.items.dosageForm',
            'consultation.investigationOrders.items.investigation',
            'consultation.investigationOrders.items.receiptItem',
        ]));
    }
}
