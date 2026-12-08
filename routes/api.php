<?php

use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\DiagnosisController;
use App\Http\Controllers\Admin\DosageController;
use App\Http\Controllers\Admin\InvestigationController;
use App\Http\Controllers\Admin\InvestigationReceiptController;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\PrescriptionInstructionOptionController;
use App\Http\Controllers\Admin\PrintHeaderSettingController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TechnicianCommissionController;
use App\Http\Controllers\Admin\TechnicianCommissionRateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisualAcuityOptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Doctor\DoctorAppointmentController;
use App\Http\Controllers\Doctor\DoctorClinicalRecordController;
use App\Http\Controllers\Doctor\DoctorPrintHeaderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected API (Sanctum token required)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::middleware('role:admin|staff')->prefix('appointments')->group(function () {
        Route::get('/patients', [PatientController::class, 'searchForAppointment']);
        Route::get('/', [AppointmentController::class, 'index']);
        Route::post('/', [AppointmentController::class, 'store']);
        Route::get('/{serialNumber}', [AppointmentController::class, 'show']);
        Route::put('/{serialNumber}', [AppointmentController::class, 'update']);
        Route::patch('/{serialNumber}', [AppointmentController::class, 'update']);
        Route::delete('/{serialNumber}', [AppointmentController::class, 'destroy']);
    });

    Route::middleware('role:doctor')->prefix('doctor/appointments')->group(function () {
        Route::get('/', [DoctorAppointmentController::class, 'index']);
        Route::get('/{serialNumber}', [DoctorAppointmentController::class, 'show']);
        Route::post('/{serialNumber}/start-prescription', [DoctorAppointmentController::class, 'startPrescription']);
        Route::put('/{serialNumber}/consultation', [DoctorClinicalRecordController::class, 'saveConsultation']);
        Route::put('/{serialNumber}/prescription', [DoctorClinicalRecordController::class, 'savePrescription']);
        Route::put('/{serialNumber}/investigation-order', [DoctorClinicalRecordController::class, 'saveInvestigationOrder']);
    });

    Route::middleware('role:doctor')->get('/doctor/clinical-catalogs', [DoctorClinicalRecordController::class, 'catalogs']);
    Route::middleware('role:doctor')->post('/doctor/complaints', [DoctorClinicalRecordController::class, 'storeComplaint']);
    Route::middleware('role:doctor')->post('/doctor/visual-acuity-options', [DoctorClinicalRecordController::class, 'storeVisualAcuityOption']);
    Route::middleware('role:doctor')->get('/doctor/print-header-settings/{documentType}', [DoctorPrintHeaderController::class, 'show'])
        ->whereIn('documentType', ['consultation_prescription', 'investigation']);
    Route::middleware('role:doctor')->post('/doctor/medicines', [DoctorClinicalRecordController::class, 'storeMedicine']);

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/permissions', [RoleController::class, 'permissions']);
        Route::post('/permissions', [RoleController::class, 'storePermission']);
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('investigations', InvestigationController::class);
        Route::apiResource('complaints', ComplaintController::class);
        Route::apiResource('diagnoses', DiagnosisController::class);
        Route::apiResource('dosages', DosageController::class);
        Route::apiResource('medicines', MedicineController::class);
        Route::apiResource('prescription-instruction-options', PrescriptionInstructionOptionController::class);
        Route::apiResource('visual-acuity-options', VisualAcuityOptionController::class);
        Route::apiResource('print-header-settings', PrintHeaderSettingController::class);
        Route::get('investigation-receipts/daily-summary', [InvestigationReceiptController::class, 'dailySummary']);
        Route::get('investigation-receipts/report-summary', [InvestigationReceiptController::class, 'reportSummary']);
        Route::get('investigation-receipts/next-number', [InvestigationReceiptController::class, 'nextNumber']);
        Route::get('investigation-receipts/pending-orders', [InvestigationReceiptController::class, 'pendingOrders']);
        Route::apiResource('investigation-receipts', InvestigationReceiptController::class);
        Route::get('patients', [PatientController::class, 'index']);
        Route::apiResource('technician-commission-rates', TechnicianCommissionRateController::class);
        Route::get('technician-commissions', [TechnicianCommissionController::class, 'index']);
        Route::post('technician-commissions/receipts/{receipt}/pay', [TechnicianCommissionController::class, 'payReceipt']);
        Route::apiResource('users', UserController::class);
    });
});
