<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrintHeaderSettingResource;
use App\Services\PrintHeaderSettingService;

class DoctorPrintHeaderController extends Controller
{
    public function show(string $documentType, PrintHeaderSettingService $service): PrintHeaderSettingResource
    {
        return new PrintHeaderSettingResource($service->getActiveSetting($documentType));
    }
}
