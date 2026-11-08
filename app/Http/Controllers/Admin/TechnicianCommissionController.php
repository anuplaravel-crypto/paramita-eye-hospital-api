<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PayTechnicianCommissionRequest;
use App\Http\Resources\TechnicianCommissionResource;
use App\Services\TechnicianCommissionService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TechnicianCommissionController extends Controller
{
    public function index(TechnicianCommissionService $service): AnonymousResourceCollection
    {
        return TechnicianCommissionResource::collection($service->getCommissions());
    }

    public function payReceipt(
        PayTechnicianCommissionRequest $request,
        int $receipt,
        TechnicianCommissionService $service
    ): AnonymousResourceCollection {
        $data = $request->validated();
        $data['paid_by_user_id'] = (int) $request->user()->getAuthIdentifier();

        return TechnicianCommissionResource::collection($service->markReceiptPaid($receipt, $data));
    }
}
