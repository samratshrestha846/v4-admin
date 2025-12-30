<?php

use App\Constants\PermissionConstants;
use Illuminate\Support\Facades\Route;
use Modules\Device\Http\Controllers\DeviceController;
use Modules\Device\Http\Controllers\DoserUsageController;
use Modules\Device\Http\Controllers\StockTypeController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/
Route::middleware('auth:api')->group(function () {
    Route::prefix('devices')->group(function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_DEVICE)->group(function () {
            Route::get('/', [DeviceController::class, 'index']);
            Route::get('/{id}', [DeviceController::class, 'show']);
            Route::post('/{id}/locations', [DeviceController::class, 'updateLocation']);
            Route::get('/{id}/locations', [DeviceController::class, 'getDeviceLocationHistoryList']);
        });

        Route::post('/', [DeviceController::class, 'store'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_DEVICE);

        Route::middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_DEVICE)->group(function () {
            Route::put('/{id}', [DeviceController::class, 'update']);
            Route::post('/{id}/stock-types', [DeviceController::class, 'updateStock']);
        });
    });
    Route::get('/device-counts', [DeviceController::class, 'deviceCountByStockType']);
    Route::get('device-logs', [DeviceController::class, 'deviceLogs'])
        ->middleware('permission:'.PermissionConstants::PERMISSION_READ_DEVICE);
    Route::get('device-configurations', [DeviceController::class, 'configuration']);
    Route::get('stock-types', [StockTypeController::class, 'index']);

    /** Doser Usage Route List */
    Route::prefix('doser-usages')->middleware('role:Super Admin|Admin')->group(function () {
        Route::put('/{id}', [DoserUsageController::class, 'update']);
    });
    /** ------------------------------------------------------------------------------------------------ */

    /** Exports Route List */
    Route::prefix('export')->group(function () {
        Route::get('/devices', [DeviceController::class, 'export']);
        Route::get('/devices/fresh-installations', [DeviceController::class, 'exportFreshInstallations']);
        Route::get('/devices/swap-overs', [DeviceController::class, 'exportSwapOvers']);
    });
    Route::get('/devices/export/weekly-tech-reports', [DeviceController::class, 'export']);

    /**Dropdown Route List */
    Route::prefix('dropdown')->group(function () {
        Route::get('/devices', [DeviceController::class, 'dropdown'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_DEVICE);
    });
});
