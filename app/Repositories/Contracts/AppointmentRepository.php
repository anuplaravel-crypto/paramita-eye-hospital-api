<?php

namespace App\Repositories\Contracts;

use App\Models\Appointment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AppointmentRepository
{
    public function paginateForStaff(?string $search): LengthAwarePaginator;

    public function paginateForDoctor(int $doctorId, ?string $search): LengthAwarePaginator;

    public function find(int $serialNumber): Appointment;

    public function findForDoctor(int $serialNumber, int $doctorId): Appointment;

    public function findForDoctorWithHistory(int $serialNumber, int $doctorId): Appointment;

    public function findDoctorIdByNameAndType(string $name, string $type): ?int;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Appointment;

    /** @param array<string, mixed> $attributes */
    public function update(Appointment $appointment, array $attributes): Appointment;

    public function delete(Appointment $appointment): void;
}
