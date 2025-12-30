<?php

use App\Constants\PermissionConstants;
use Illuminate\Support\Facades\Route;
use Modules\CarbonCredit\Http\Controllers\CarbonCreditClaimController;
use Modules\CarbonCredit\Http\Controllers\CarbonCreditController;
use Modules\CarbonCredit\Http\Controllers\CarbonCreditDownloadableController;
use Modules\CarbonCredit\Http\Controllers\CarbonCreditTopPerformerController;

Route::middleware('auth:api')->group(function () {
    Route::prefix('carbon-credit-claims')->group(function () {
        Route::get('/', [CarbonCreditClaimController::class, 'index'])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CARBON_CREDIT_CLAIM);
        Route::post('/', [CarbonCreditClaimController::class, 'store'])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_CARBON_CREDIT_CLAIM);
        Route::get('/{id}', [CarbonCreditClaimController::class, 'show'])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CARBON_CREDIT_CLAIM);
        Route::put('/{id}', [CarbonCreditClaimController::class, 'update'])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CARBON_CREDIT_CLAIM);
        Route::delete('/{id}', [CarbonCreditClaimController::class, 'delete'])->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_CARBON_CREDIT_CLAIM);
    });

    Route::get('sites/{id}/carbon-credits', [CarbonCreditController::class, 'carbonCredits']);
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('kpis')->group(function () {
        Route::get('carbon-credits/top-performers/sites', [CarbonCreditTopPerformerController::class, 'siteCarbonCreditPerformer']);
        Route::get('carbon-credits/top-performers/customer-properties', [CarbonCreditTopPerformerController::class, 'customerPropertyCarbonCreditPerformer']);
        Route::get('carbon-credits/top-performers/customers', [CarbonCreditTopPerformerController::class, 'customerCarbonCreditPerformer']);
        Route::get('carbon-credits', [CarbonCreditController::class, 'carbonCreditKpi']);
        Route::get('carbon-emission-reductions', [CarbonCreditController::class, 'carbonCreditEmissions']);
    });
});

Route::prefix('carbon-credits')->group(function () {
    Route::get('/exports', [CarbonCreditDownloadableController::class, 'downloadCarbonCredit']);
});
