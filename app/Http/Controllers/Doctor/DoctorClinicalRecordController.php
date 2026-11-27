<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveConsultationRequest;
use App\Http\Requests\SaveInvestigationOrderRequest;
use App\Http\Requests\SavePrescriptionRequest;
use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Requests\StoreVisualAcuityOptionRequest;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\ComplaintResource;
use App\Http\Resources\MedicineResource;
use App\Http\Resources\VisualAcuityOptionResource;
use App\Models\Appointment;
use App\Models\Complaint;
use App\Models\Dosage;
use App\Models\Investigation;
use App\Models\Medicine;
use App\Models\PrescriptionInstructionOption;
use App\Models\VisualAcuityOption;
use App\Services\ComplaintService;
use App\Services\DoctorClinicalRecordService;
use App\Services\MedicineService;
use App\Services\VisualAcuityOptionService;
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
                    ->get(['id', 'name', 'sort_order']),
                'visual_acuity_options' => VisualAcuityOption::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(['id', 'right_eye', 'left_eye'])
                    ->flatMap(fn (VisualAcuityOption $option): array => array_values(array_filter([
                        $option->right_eye === null ? null : [
                            'id' => $option->id,
                            'eye_side' => 'right_eye',
                            'value' => $option->right_eye,
                            'label' => $option->right_eye,
                        ],
                        $option->left_eye === null ? null : [
                            'id' => $option->id,
                            'eye_side' => 'left_eye',
                            'value' => $option->left_eye,
                            'label' => $option->left_eye,
                        ],
                    ])))
                    ->reject(fn (array $option): bool => strtolower($option['value']) === 'custom')
                    ->values(),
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
                    ->whereIn('option_type', ['dose', 'frequency', 'duration', 'meal_timing', 'advice', 'next_visit'])
                    ->orderBy('option_type')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(['id', 'option_type', 'dosage_form_id', 'route', 'dose', 'frequency', 'duration', 'meal_timing', 'advice', 'next_visit']),
                'investigations' => Investigation::query()
                    ->orderBy('name')
                    ->get(['id', 'name', 'price']),
            ],
        ]);
    }

    public function storeVisualAcuityOption(
        StoreVisualAcuityOptionRequest $request,
        VisualAcuityOptionService $service
    ): JsonResponse {
        $data = $request->validated();
        $data['is_active'] = true;
        $currentMaxSortOrder = VisualAcuityOption::query()
            ->whereNotNull($data['eye_side'])
            ->max('sort_order');
        $data['sort_order'] ??= $currentMaxSortOrder === null ? 0 : (int) $currentMaxSortOrder + 1;

        return (new VisualAcuityOptionResource($service->createOption($data)))
            ->response()
            ->setStatusCode(201);
    }

    public function storeComplaint(StoreComplaintRequest $request, ComplaintService $service): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = (int) $request->user()->getAuthIdentifier();
        $data['is_active'] = true;

        if (! array_key_exists('sort_order', $data)) {
            $data['sort_order'] = (int) (Complaint::query()->max('sort_order') ?? -1) + 1;
        }

        return (new ComplaintResource($service->createComplaint($data)))
            ->response()
            ->setStatusCode(201);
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
