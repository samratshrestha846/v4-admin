<?php

use App\Constants\PermissionConstants;
use Illuminate\Support\Facades\Route;
use Modules\Setting\Http\Controllers\AlarmTypeController;
use Modules\Setting\Http\Controllers\CeresTagTokenController;
use Modules\Setting\Http\Controllers\NetValueCreationController;
use Modules\Setting\Http\Controllers\UdoseStopReasonController;

Route::get('dropdown/alarm-types', [AlarmTypeController::class, 'dropdown']);

Route::middleware('auth:api')->group(function () {
    Route::post('net-value-creations', [NetValueCreationController::class, 'createNetValue']);

    Route::prefix('alarm-types')->group(function () {
        Route::get('/', [AlarmTypeController::class, 'index'])->middleware('permission:'.PermissionConstants::PERMISSION_READ_ALARM_TYPE);
        Route::post('/', [AlarmTypeController::class, 'store'])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_ALARM_TYPE);
        Route::get('/{id}', [AlarmTypeController::class, 'show'])->middleware('permission:'.PermissionConstants::PERMISSION_READ_ALARM_TYPE);
        Route::put('/{id}', [AlarmTypeController::class, 'update'])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_ALARM_TYPE);
    });

    Route::prefix('udose-stop-reasons')->group(function () {
        Route::get('/', [UdoseStopReasonController::class, 'index']);
        Route::get('/{id}', [UdoseStopReasonController::class, 'show']);
        Route::post('/', [UdoseStopReasonController::class, 'store']);
        Route::put('/{id}', [UdoseStopReasonController::class, 'update']);
        Route::delete('/{id}', [UdoseStopReasonController::class, 'destroy']);
    });
    Route::get('export/udose-stop-reasons', [UdoseStopReasonController::class, 'export']);

    Route::post('/ceres-tag/grant-url', [CeresTagTokenController::class, 'grantUrl']);
    Route::post('/ceres-tag/grant-add-links', [CeresTagTokenController::class, 'grantLink']);
    Route::get('/ceres-tag/grant-access', [CeresTagTokenController::class, 'grantAccess']);
    Route::post('/ceres-tag/property-unlinks', [CeresTagTokenController::class, 'propertyUnlinkFromCeresTag']);
    Route::get('/ceres-tag/property-links', [CeresTagTokenController::class, 'linkedPropertyList']);
});
