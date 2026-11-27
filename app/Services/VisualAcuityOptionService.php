<?php

namespace App\Services;

use App\Models\VisualAcuityOption;
use App\Repositories\Contracts\VisualAcuityOptionRepository;
use Illuminate\Support\Collection;

class VisualAcuityOptionService
{
    public function __construct(private VisualAcuityOptionRepository $repository) {}

    /** @return Collection<int, VisualAcuityOption> */
    public function getOptions(bool $activeOnly = false): Collection
    {
        return $this->repository->all($activeOnly);
    }

    public function getOption(int $id): VisualAcuityOption
    {
        return $this->repository->findById($id);
    }

    /** @param array<string, mixed> $data */
    public function createOption(array $data): VisualAcuityOption
    {
        return $this->repository->create($this->normalizeOptionData($data));
    }

    /** @param array<string, mixed> $data */
    public function updateOption(int $id, array $data): VisualAcuityOption
    {
        $option = $this->repository->findById($id);

        return $this->repository->update($option, $this->normalizeOptionData($data));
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
        $value = trim((string) $data['value']);
        $isRightEye = $data['eye_side'] === 'right_eye';

        $attributes = [
            'right_eye' => $isRightEye ? $value : null,
            'left_eye' => $isRightEye ? null : $value,
        ];

        foreach (['sort_order', 'is_active'] as $field) {
            if (array_key_exists($field, $data)) {
                $attributes[$field] = $data[$field];
            }
        }

        return $attributes;
    }
}
