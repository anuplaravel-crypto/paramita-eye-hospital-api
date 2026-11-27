<?php

namespace App\Services;

use App\Models\Appointment;
use App\Repositories\Contracts\AppointmentRepository;
use App\Repositories\Contracts\PatientRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentService
{
    private const DOCTOR_NAME = 'Dr. Hari Sankar Das';

    private const DOCTOR_TYPE = 'indoor';

    public function __construct(
        private AppointmentRepository $repository,
        private PatientRepository $patientRepository,
        private PatientService $patientService
    ) {}

    public function getStaffAppointments(?string $search): LengthAwarePaginator
    {
        return $this->repository->paginateForStaff($search);
    }

    public function getDoctorAppointments(int $doctorId, ?string $search): LengthAwarePaginator
    {
        return $this->repository->paginateForDoctor($doctorId, $search);
    }

    public function getAppointment(int $serialNumber): Appointment
    {
        return $this->repository->find($serialNumber);
    }

    public function getDoctorAppointment(int $serialNumber, int $doctorId): Appointment
    {
        return $this->repository->findForDoctor($serialNumber, $doctorId);
    }

    public function getDoctorAppointmentWithHistory(int $serialNumber, int $doctorId): Appointment
    {
        return $this->repository->findForDoctorWithHistory($serialNumber, $doctorId);
    }

    /** @param array<string, mixed> $data */
    public function createAppointment(array $data, int $userId): Appointment
    {
        return DB::transaction(function () use ($data, $userId): Appointment {
            $doctorId = $this->repository->findDoctorIdByNameAndType(self::DOCTOR_NAME, self::DOCTOR_TYPE);

            if ($doctorId === null) {
                throw ValidationException::withMessages([
                    'doctor_id' => 'Dr. Hari Sankar Das must have the doctor role and Indoor type before appointments can be assigned.',
                ]);
            }

            if (! empty($data['patient_id'])) {
                $patient = $this->patientRepository->find((int) $data['patient_id']);
            } else {
                $patient = $this->patientService->createPatient([
                    'name' => $data['name'],
                    'age' => $data['age'],
                    'gender' => $data['gender'],
                    'phone' => $data['phone'],
                ], $userId);
            }

            return $this->repository->create([
                'date' => $data['date'],
                'patient_id' => $patient->id,
                'doctor_id' => $doctorId,
                'status' => 'waiting',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function updateAppointment(int $serialNumber, array $data, int $userId): Appointment
    {
        return DB::transaction(function () use ($serialNumber, $data, $userId): Appointment {
            $appointment = $this->repository->find($serialNumber);
            $patientAttributes = [
                'name' => $data['name'],
                'age' => $data['age'],
                'gender' => $data['gender'],
                'phone' => $data['phone'],
            ];
            $patient = $appointment->patient_id === null
                ? $this->patientService->createPatient($patientAttributes, $userId)
                : $this->patientRepository->find((int) $appointment->patient_id);

            $this->patientRepository->update($patient, [
                ...$patientAttributes,
                'updated_by' => $userId,
            ]);

            return $this->repository->update($appointment, [
                'date' => $data['date'],
                'patient_id' => $patient->id,
                'updated_by' => $userId,
            ]);
        });
    }

    public function deleteAppointment(int $serialNumber): void
    {
        $this->repository->delete($this->repository->find($serialNumber));
    }

    public function startPrescription(int $serialNumber, int $doctorId): Appointment
    {
        $appointment = $this->repository->findForDoctor($serialNumber, $doctorId);

        if ($appointment->status === 'completed') {
            throw ValidationException::withMessages([
                'appointment' => 'This appointment has already been completed.',
            ]);
        }

        if ($appointment->status === 'waiting') {
            return $this->repository->update($appointment, [
                'status' => 'in_progress',
                'prescription_started_at' => now(),
                'updated_by' => $doctorId,
            ]);
        }

        return $appointment;
    }
}
