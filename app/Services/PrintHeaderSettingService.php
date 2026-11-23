<?php

namespace App\Services;

use App\Models\PrintHeaderSetting;
use App\Repositories\Contracts\PrintHeaderSettingRepository;
use Illuminate\Support\Collection;

class PrintHeaderSettingService
{
    public function __construct(private PrintHeaderSettingRepository $repository) {}

    /** @return Collection<int, PrintHeaderSetting> */
    public function getSettings(): Collection
    {
        return $this->repository->all();
    }

    public function getSetting(int $id): PrintHeaderSetting
    {
        return $this->repository->findById($id);
    }

    public function getActiveSetting(string $documentType): ?PrintHeaderSetting
    {
        return $this->repository->findActiveByDocumentType($documentType);
    }

    /** @param array<string, mixed> $data */
    public function createSetting(array $data): PrintHeaderSetting
    {
        $setting = $this->repository->create($data);

        return $this->repository->findById($setting->id);
    }

    /** @param array<string, mixed> $data */
    public function updateSetting(int $id, array $data): PrintHeaderSetting
    {
        $setting = $this->repository->findById($id);
        $this->repository->update($setting, $data);

        return $this->repository->findById($id);
    }

    public function deleteSetting(int $id): void
    {
        $this->repository->delete($this->repository->findById($id));
    }
}
