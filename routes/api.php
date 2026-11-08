<?php

use App\Http\Controllers\Admin\InvestigationController;
use App\Http\Controllers\Admin\InvestigationReceiptController;
use App\Http\Controllers\Admin\PrescriptionIntakeController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TechnicianCommissionController;
use App\Http\Controllers\Admin\TechnicianCommissionRateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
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

    Route::middleware('role:admin|staff')->prefix('prescription-intakes')->group(function () {
        Route::get('/patients', [PrescriptionIntakeController::class, 'patients']);
        Route::get('/', [PrescriptionIntakeController::class, 'index']);
        Route::post('/', [PrescriptionIntakeController::class, 'store']);
        Route::get('/{prescriptionIntake}', [PrescriptionIntakeController::class, 'show']);
        Route::put('/{prescriptionIntake}', [PrescriptionIntakeController::class, 'update']);
        Route::patch('/{prescriptionIntake}', [PrescriptionIntakeController::class, 'update']);
        Route::delete('/{prescriptionIntake}', [PrescriptionIntakeController::class, 'destroy']);
    });

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/permissions', [RoleController::class, 'permissions']);
        Route::post('/permissions', [RoleController::class, 'storePermission']);
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('investigations', InvestigationController::class);
        Route::get('investigation-receipts/daily-summary', [InvestigationReceiptController::class, 'dailySummary']);
        Route::get('investigation-receipts/next-number', [InvestigationReceiptController::class, 'nextNumber']);
        Route::apiResource('investigation-receipts', InvestigationReceiptController::class);
        Route::apiResource('technician-commission-rates', TechnicianCommissionRateController::class);
        Route::get('technician-commissions', [TechnicianCommissionController::class, 'index']);
        Route::post('technician-commissions/receipts/{receipt}/pay', [TechnicianCommissionController::class, 'payReceipt']);
        Route::apiResource('users', UserController::class);
    });
});
