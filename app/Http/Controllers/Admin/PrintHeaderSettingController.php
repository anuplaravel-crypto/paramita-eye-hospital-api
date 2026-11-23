<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrintHeaderSettingRequest;
use App\Http\Requests\UpdatePrintHeaderSettingRequest;
use App\Http\Resources\MessageResource;
use App\Http\Resources\PrintHeaderSettingResource;
use App\Services\PrintHeaderSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PrintHeaderSettingController extends Controller
{
    public function index(PrintHeaderSettingService $service): AnonymousResourceCollection
    {
        return PrintHeaderSettingResource::collection($service->getSettings());
    }

    public function store(StorePrintHeaderSettingRequest $request, PrintHeaderSettingService $service): JsonResponse
    {
        return (new PrintHeaderSettingResource($service->createSetting($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $printHeaderSetting, PrintHeaderSettingService $service): PrintHeaderSettingResource
    {
        return new PrintHeaderSettingResource($service->getSetting($printHeaderSetting));
    }

    public function update(
        UpdatePrintHeaderSettingRequest $request,
        int $printHeaderSetting,
        PrintHeaderSettingService $service
    ): PrintHeaderSettingResource {
        return new PrintHeaderSettingResource($service->updateSetting($printHeaderSetting, $request->validated()));
    }

    public function destroy(int $printHeaderSetting, PrintHeaderSettingService $service): MessageResource
    {
        $service->deleteSetting($printHeaderSetting);

        return new MessageResource(['message' => 'Print header setting deleted successfully.']);
    }
}
