<?php

namespace App\Repositories;

use App\Models\Appointment;
use App\Models\User;
use App\Repositories\Contracts\AppointmentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EloquentAppointmentRepository implements AppointmentRepository
{
    public function paginateForStaff(?string $search): LengthAwarePaginator
    {
        return Appointment::query()
            ->with(['doctor:id,name', 'patient:id,patient_code,name,age,gender,phone'])
            ->when($search !== null && $search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereHas('patient', fn ($patients) => $patients
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%'))
                        ->orWhereHas('patient', fn ($patients) => $patients->where('patient_code', 'like', '%'.$search.'%'))
                        ->orWhere('date', 'like', '%'.$search.'%')
                        ->orWhere('serial_number', ctype_digit($search) ? (int) $search : -1);
                });
            })
            ->orderByDesc('date')
            ->orderByDesc('serial_number')
            ->paginate(25);
    }

    public function paginateForDoctor(int $doctorId, ?string $search): LengthAwarePaginator
    {
        return Appointment::query()
            ->with(['doctor:id,name', 'patient:id,patient_code,name,age,gender,phone'])
            ->where('doctor_id', $doctorId)
            ->when($search !== null && $search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereHas('patient', fn ($patients) => $patients
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%'))
                        ->orWhereHas('patient', fn ($patients) => $patients->where('patient_code', 'like', '%'.$search.'%'))
                        ->orWhere('date', 'like', '%'.$search.'%')
                        ->orWhere('serial_number', ctype_digit($search) ? (int) $search : -1);
                });
            })
            ->orderByRaw("CASE WHEN status = 'in_progress' THEN 0 ELSE 1 END")
            ->orderByDesc('date')
            ->orderByDesc('serial_number')
            ->paginate(25);
    }

    public function find(int $serialNumber): Appointment
    {
        return Appointment::query()->with(['doctor:id,name', 'patient:id,patient_code,name,age,gender,phone'])->findOrFail($serialNumber);
    }

    public function findForDoctor(int $serialNumber, int $doctorId): Appointment
    {
        return Appointment::query()
            ->with(['doctor:id,name', 'patient:id,patient_code,name,age,gender,phone'])
            ->where('doctor_id', $doctorId)
            ->findOrFail($serialNumber);
    }

    public function findForDoctorWithHistory(int $serialNumber, int $doctorId): Appointment
    {
        return Appointment::query()
            ->with([
                'doctor:id,name',
                'patient:id,patient_code,name,age,gender,phone',
                'patient.appointments' => fn ($appointments) => $appointments
                    ->where('serial_number', '!=', $serialNumber)
                    ->orderByDesc('date')
                    ->orderByDesc('serial_number')
                    ->limit(10),
                'patient.appointments.consultation.prescriptions.items',
            ])
            ->where('doctor_id', $doctorId)
            ->findOrFail($serialNumber);
    }

    public function findDoctorIdByNameAndType(string $name, string $type): ?int
    {
        $doctorId = User::query()
            ->where('name', $name)
            ->where('type', $type)
            ->whereHas('roles', function (Builder $query): void {
                $query->where('name', 'doctor')->where('guard_name', 'web');
            })
            ->value('id');

        return $doctorId === null ? null : (int) $doctorId;
    }

    public function create(array $attributes): Appointment
    {
        $appointment = Appointment::query()->create($attributes);

        return $this->find((int) $appointment->serial_number);
    }

    public function update(Appointment $appointment, array $attributes): Appointment
    {
        $appointment->fill($attributes)->save();

        return $this->find((int) $appointment->serial_number);
    }

    public function delete(Appointment $appointment): void
    {
        $appointment->delete();
    }
}
