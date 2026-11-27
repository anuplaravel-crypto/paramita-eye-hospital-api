<?php

namespace App\Services;

use App\Models\PrescriptionInstructionOption;
use App\Repositories\Contracts\PrescriptionInstructionOptionRepository;
use Illuminate\Support\Collection;

class PrescriptionInstructionOptionService
{
    public function __construct(private PrescriptionInstructionOptionRepository $repository) {}

    /** @return Collection<int, PrescriptionInstructionOption> */
    public function getOptions(): Collection
    {
        return $this->repository->all();
    }

    public function getOption(int $id): PrescriptionInstructionOption
    {
        return $this->repository->findById($id);
    }

    /** @param array<string, mixed> $data */
    public function createOption(array $data): PrescriptionInstructionOption
    {
        $option = $this->repository->create($this->normalizeOptionData($data));

        return $this->repository->findById($option->id);
    }

    /** @param array<string, mixed> $data */
    public function updateOption(int $id, array $data): PrescriptionInstructionOption
    {
        $option = $this->repository->findById($id);
        $this->repository->update($option, $this->normalizeOptionData($data));

        return $this->repository->findById($id);
    }

    public function deleteOption(int $id): void
    {
        $this->repository->delete($this->repository->findById($id));
    }

    /** @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function normalizeOptionData(array $data): array
    {
        $type = $data['option_type'];

        foreach (['dose', 'frequency', 'duration', 'instruction', 'meal_timing', 'advice', 'next_visit'] as $field) {
            if ($field !== $type) {
                $data[$field] = null;
            }
        }

        $data['advice_hash'] = $type === 'advice' && filled($data['advice'] ?? null)
            ? hash('sha256', mb_strtolower(trim($data['advice']), 'UTF-8'))
            : null;

        if (! in_array($type, ['dose', 'meal_timing'], true)) {
            $data['dosage_form_id'] = null;
        }

        if ($type !== 'dose') {
            $data['route'] = null;
        }

        return $data;
    }
}
