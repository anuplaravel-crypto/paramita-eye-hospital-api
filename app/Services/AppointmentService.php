<?php

namespace App\Services;

use App\Models\Appointment;
use App\Repositories\Contracts\AppointmentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class AppointmentService
{
    private const DOCTOR_NAME = 'Dr. Hari Sankar Das';

    private const DOCTOR_TYPE = 'indoor';

    public function __construct(private AppointmentRepository $repository) {}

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

    /** @param array<string, mixed> $data */
    public function createAppointment(array $data, int $userId): Appointment
    {
        $doctorId = $this->repository->findDoctorIdByNameAndType(self::DOCTOR_NAME, self::DOCTOR_TYPE);

        if ($doctorId === null) {
            throw ValidationException::withMessages([
                'doctor_id' => 'Dr. Hari Sankar Das must have the doctor role and Indoor type before appointments can be assigned.',
            ]);
        }

        return $this->repository->create([
            ...$data,
            'doctor_id' => $doctorId,
            'status' => 'waiting',
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);
    }

    /** @param array<string, mixed> $data */
    public function updateAppointment(int $serialNumber, array $data, int $userId): Appointment
    {
        $appointment = $this->repository->find($serialNumber);

        return $this->repository->update($appointment, [
            ...$data,
            'updated_by' => $userId,
        ]);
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
