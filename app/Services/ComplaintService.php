<?php

namespace App\Services;

use App\Models\Complaint;
use App\Repositories\Contracts\ComplaintRepository;
use Illuminate\Support\Collection;

class ComplaintService
{
    public function __construct(private ComplaintRepository $complaintRepository) {}

    /** @return Collection<int, Complaint> */
    public function getComplaints(): Collection
    {
        return $this->complaintRepository->all();
    }

    public function getComplaint(int $id): Complaint
    {
        return $this->complaintRepository->findById($id);
    }

    /** @param array{name: string, description?: ?string, sort_order?: int, is_active?: bool, created_by?: ?int} $data */
    public function createComplaint(array $data): Complaint
    {
        return $this->complaintRepository->create($data);
    }

    /** @param array{name?: string, description?: ?string, sort_order?: int, is_active?: bool} $data */
    public function updateComplaint(int $id, array $data): Complaint
    {
        $complaint = $this->complaintRepository->findById($id);

        return $this->complaintRepository->update($complaint, $data);
    }

    public function deleteComplaint(int $id): void
    {
        $this->complaintRepository->delete($this->complaintRepository->findById($id));
    }
}
