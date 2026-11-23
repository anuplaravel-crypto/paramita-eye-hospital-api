<?php

namespace App\Repositories;

use App\Models\PrintHeaderSetting;
use App\Repositories\Contracts\PrintHeaderSettingRepository;
use Illuminate\Support\Collection;

class EloquentPrintHeaderSettingRepository implements PrintHeaderSettingRepository
{
    /** @return Collection<int, PrintHeaderSetting> */
    public function all(): Collection
    {
        return PrintHeaderSetting::query()
            ->orderBy('document_type')
            ->get();
    }

    public function findById(int $id): PrintHeaderSetting
    {
        return PrintHeaderSetting::query()->findOrFail($id);
    }

    public function findActiveByDocumentType(string $documentType): ?PrintHeaderSetting
    {
        return PrintHeaderSetting::query()
            ->where('document_type', $documentType)
            ->where('is_active', true)
            ->first();
    }

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): PrintHeaderSetting
    {
        return PrintHeaderSetting::query()->create($attributes);
    }

    /** @param array<string, mixed> $attributes */
    public function update(PrintHeaderSetting $setting, array $attributes): PrintHeaderSetting
    {
        $setting->fill($attributes)->save();

        return $setting;
    }

    public function delete(PrintHeaderSetting $setting): void
    {
        $setting->delete();
    }
}
