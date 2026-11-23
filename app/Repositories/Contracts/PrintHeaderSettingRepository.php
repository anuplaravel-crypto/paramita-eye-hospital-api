<?php

namespace App\Repositories\Contracts;

use App\Models\PrintHeaderSetting;
use Illuminate\Support\Collection;

interface PrintHeaderSettingRepository
{
    /** @return Collection<int, PrintHeaderSetting> */
    public function all(): Collection;

    public function findById(int $id): PrintHeaderSetting;

    public function findActiveByDocumentType(string $documentType): ?PrintHeaderSetting;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): PrintHeaderSetting;

    /** @param array<string, mixed> $attributes */
    public function update(PrintHeaderSetting $setting, array $attributes): PrintHeaderSetting;

    public function delete(PrintHeaderSetting $setting): void;
}
