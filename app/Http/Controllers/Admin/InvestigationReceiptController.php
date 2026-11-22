<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DailyInvestigationReceiptSummaryRequest;
use App\Http\Requests\InvestigationReportSummaryRequest;
use App\Http\Requests\NextInvestigationReceiptNumberRequest;
use App\Http\Requests\StoreInvestigationReceiptRequest;
use App\Http\Requests\UpdateInvestigationReceiptRequest;
use App\Http\Resources\DailyInvestigationReceiptSummaryResource;
use App\Http\Resources\InvestigationReceiptResource;
use App\Http\Resources\InvestigationReportSummaryResource;
use App\Http\Resources\MessageResource;
use App\Http\Resources\NextInvestigationReceiptNumberResource;
use App\Services\InvestigationReceiptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InvestigationReceiptController extends Controller
{
    public function dailySummary(
        DailyInvestigationReceiptSummaryRequest $request,
        InvestigationReceiptService $receiptService
    ): DailyInvestigationReceiptSummaryResource {
        return new DailyInvestigationReceiptSummaryResource(
            $receiptService->dailyFinancialSummary(
                $request->validated('date'),
                $request->validated('investigation_id')
            )
        );
    }

    public function reportSummary(
        InvestigationReportSummaryRequest $request,
        InvestigationReceiptService $receiptService
    ): InvestigationReportSummaryResource {
        return new InvestigationReportSummaryResource(
            $receiptService->financialSummaryForPeriod(
                $request->validated('from_date'),
                $request->validated('to_date'),
                $request->validated('investigation_id'),
                $request->validated('investigation_type'),
                $request->validated('doctor_name'),
                $request->validated('technician_id')
            )
        );
    }

    public function nextNumber(
        NextInvestigationReceiptNumberRequest $request,
        InvestigationReceiptService $receiptService
    ): NextInvestigationReceiptNumberResource {
        return new NextInvestigationReceiptNumberResource(
            $receiptService->nextReceiptNumber($request->validated('investigation_type'))
        );
    }

    public function index(InvestigationReceiptService $receiptService): AnonymousResourceCollection
    {
        return InvestigationReceiptResource::collection($receiptService->getReceipts());
    }

    public function pendingOrders(Request $request, InvestigationReceiptService $receiptService): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'investigation_type' => ['nullable', 'in:indoor,outdoor'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        return response()->json([
            'data' => $receiptService->pendingOrders(
                $filters['search'] ?? null,
                $filters['investigation_type'] ?? null,
                $filters['date'] ?? now()->toDateString()
            ),
        ]);
    }

    public function show(int $investigationReceipt, InvestigationReceiptService $receiptService): InvestigationReceiptResource
    {
        return new InvestigationReceiptResource($receiptService->getReceipt($investigationReceipt));
    }

    public function store(
        StoreInvestigationReceiptRequest $request,
        InvestigationReceiptService $receiptService
    ): JsonResponse {
        $data = $request->validated();
        $data['updated_by'] = (int) $request->user()->getAuthIdentifier();

        return (new InvestigationReceiptResource($receiptService->createReceipt($data)))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateInvestigationReceiptRequest $request,
        int $investigationReceipt,
        InvestigationReceiptService $receiptService
    ): InvestigationReceiptResource {
        $data = $request->validated();
        $data['updated_by'] = (int) $request->user()->getAuthIdentifier();

        return new InvestigationReceiptResource(
            $receiptService->updateReceipt($investigationReceipt, $data)
        );
    }

    public function destroy(int $investigationReceipt, InvestigationReceiptService $receiptService): MessageResource
    {
        $receiptService->deleteReceipt($investigationReceipt);

        return new MessageResource(['message' => 'Investigation receipt deleted successfully.']);
    }
}
