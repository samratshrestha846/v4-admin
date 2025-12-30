<?php

use App\Constants\PermissionConstants;
use Illuminate\Support\Facades\Route;
use Modules\Note\Http\Controllers\NoteController;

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
    Route::prefix('supplement-deliveries')->group(function () {
        Route::get('/', [NoteController::class, 'index']);
        Route::get('/{id}', [NoteController::class, 'showSupplementRefill']);
    })->middleware('permission:'.PermissionConstants::PERMISSION_READ_NOTE_SUPPLEMENT_DELIVERIES);

    Route::prefix('device-maintenances')->group(function () {
        Route::get('/', [NoteController::class, 'getDeviceMaintenanceList']);
        Route::get('/{id}', [NoteController::class, 'showDeviceMaintenance']);
    })->middleware('permission:'.PermissionConstants::PERMISSION_READ_NOTE_DEVICE_MAINTENANCE);

    Route::prefix('dit-users')->group(function () {
        Route::get('/', [NoteController::class, 'getUserList']);
    })->middleware('permission:'.PermissionConstants::PERMISSION_READ_NOTE_DIT_USER);

});
