<?php

use App\Constants\PermissionConstants;
use App\Http\Controllers\NutrientCalculator\NutrientCalculatorController;
use Illuminate\Support\Facades\Route;
use Modules\Site\Http\Controllers\UDoseSiteController;
use Modules\Site\Http\Controllers\V1\SiteController;

Route::middleware('auth:api')->group(function () {
    /** Sites Route List */
    Route::prefix('sites')->group(function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE)->group(function () {
            Route::get('/', [SiteController::class, 'index']);
            Route::get('/{id}', [SiteController::class, 'show']);
        });
        Route::post(
            '/',
            [SiteController::class, 'store']
        )->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_UDOSE);
        Route::put('/{id}', [
            SiteController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_UDOSE);
    });

    /** ------------------------------------------------------------------------------------------------ */

    /** Nutrient Calculator Route List */
    Route::get('nutrient-calculator', [NutrientCalculatorController::class, 'index']);
    /** ------------------------------------------------------------------------------------------------ */

    /** Sites Route List */
    Route::prefix('udose-sites')->group(function () {
        Route::post('/', [
            UDoseSiteController::class,
            'store',
        ])->middleware('permission.'.PermissionConstants::PERMISSION_UPDATE_UDOSE);
        Route::put('/{id}', [
            UDoseSiteController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_UDOSE);
    });
});
