<?php

use App\Constants\PermissionConstants;
use Illuminate\Support\Facades\Route;
use Modules\Dashboard\Http\Controllers\UdoseAgDashboardController;
use Modules\Horticulture\Http\Controllers\ArmedMessageController;
use Modules\Horticulture\Http\Controllers\BlockController;
use Modules\Horticulture\Http\Controllers\CropableController;
use Modules\Horticulture\Http\Controllers\CropController;
use Modules\Horticulture\Http\Controllers\CropLifeCycleController;
use Modules\Horticulture\Http\Controllers\EndOfRunController;
use Modules\Horticulture\Http\Controllers\FertilizerController;
use Modules\Horticulture\Http\Controllers\PaddockController;
use Modules\Horticulture\Http\Controllers\RunningVolumeController;
use Modules\Horticulture\Http\Controllers\StartMessageController;
use Modules\Horticulture\Http\Controllers\SubBlockController;
use Modules\Horticulture\Http\Controllers\UDoseAgController;
use Modules\Horticulture\Http\Controllers\UdoseAgDailyMessageController;
use Modules\Horticulture\Http\Controllers\UDoseAgSessionCommandController;
use Modules\Horticulture\Http\Controllers\UdoseAgSessionSummaryController;

/*
    |--------------------------------------------------------------------------
    | uDOSE AGS API Routes
    |--------------------------------------------------------------------------
*/

Route::get('udose-ags/{id}/udose-ag-session-commands', [UdoseAgSessionCommandController::class, 'listByUDoseAg']);

Route::middleware('auth:api')->group(function () {
    Route::prefix('udose-ags')->group(function () {
        Route::get('', [UDoseAgController::class, 'index'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE_AG);
        Route::post('', [UDoseAgController::class, 'store'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_UDOSE_AG);
        Route::get('/site-activities', [UDoseAgController::class, 'siteActivities'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG);
        Route::get('/{id}/site-activities', [UDoseAgController::class, 'siteActivitiesById'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG);
        Route::get('/site-locations', [UdoseAgSessionSummaryController::class, 'siteLocations'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG);

        Route::get('/{id}', [UDoseAgController::class, 'show'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE_AG);
        Route::put('/{id}', [UDoseAgController::class, 'update'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_UDOSE_AG);
        Route::delete('/{id}', [UDoseAgController::class, 'destroy'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_UDOSE_AG);

        Route::get('/{id}/daily-messages', [UdoseAgDailyMessageController::class, 'index'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_MESSAGE);
        Route::get('/{id}/udose-ag-session-summaries', [UdoseAgSessionSummaryController::class, 'index'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_SESSION);
        Route::get('/{id}/udose-ag-session-summaries/{session_summary_id}', [
            UdoseAgSessionSummaryController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE_AG_SESSION);

        Route::get('/{id}/start-messages/{session_id}', [
            StartMessageController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_MESSAGE);
        Route::get('/{id}/running-volumes/{session_id}', [
            RunningVolumeController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_MESSAGE);
        Route::get('/{id}/end-of-runs/{session_id}', [
            EndOfRunController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_MESSAGE);
        Route::get('/{id}/armed-messages/{session_id}', [
            ArmedMessageController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_MESSAGE);
        Route::get('/latest/activities', [
            UDoseAgController::class, 'latestActivities',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG);
        Route::get('/latest/session-summaries', [
            UdoseAgSessionSummaryController::class, 'latestUDoseAgSummary',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG);
    });

    Route::get('/udose-ag-session-summaries/{session_summary_id}/fertilizer-analysis',
        [UdoseAgSessionSummaryController::class, 'fertilizerAnalysis']
    );
    Route::get('/udose-ag-session-summaries/{session_summary_id}', [UdoseAgSessionSummaryController::class, 'show'])
        ->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE_AG_SESSION);
    Route::put('/udose-ag-session-summaries/{session_summary_id}', [UdoseAgSessionSummaryController::class, 'update']);

    //    Route::prefix('udose-ag-session-commands')->group(function () {
    //       Route::post('/{type}', [UdoseAgSessionCommandController::class, 'store'])->whereIn('type', ['start', 'stop']);
    //    });

    Route::prefix('sub-blocks/{subblock_id}')->group(function () {
        Route::post('crops', [CropableController::class, 'storeSubBlockCrop']);
        Route::get('crops', [CropableController::class, 'getSubBlockCrops']);
    });

    Route::prefix('blocks/{block_id}')->group(function () {
        Route::post('crops', [CropableController::class, 'storeBlockCrop']);
        Route::get('crops', [CropableController::class, 'getBlockCrops']);
    });

    Route::prefix('paddocks')->group(function () {
        Route::get('', [
            PaddockController::class, 'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_PADDOCK);
        Route::post('', [
            PaddockController::class, 'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_PADDOCK);
        Route::get('/{id}',
            [PaddockController::class, 'show'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_PADDOCK);
        Route::put('/{id}', [
            PaddockController::class, 'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_PADDOCK);
        Route::delete('/{id}', [
            PaddockController::class, 'destroy',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_PADDOCK);
        Route::get('/{id}/blocks', [
            PaddockController::class, 'blockList',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_BLOCK);
        Route::post('/{id}/blocks', [
            PaddockController::class, 'storeBlock',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_BLOCK);
    });

    Route::prefix('blocks')->group(function () {
        Route::get('/{id}', [BlockController::class, 'show'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_BLOCK);
        Route::put('/{id}', [BlockController::class, 'update'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_BLOCK);
        Route::delete('/{id}', [BlockController::class, 'destroy'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_BLOCK);
        Route::get('/{id}/sub-blocks', [BlockController::class, 'subBlockList'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_SUB_BLOCK);
        Route::post('/{id}/sub-blocks', [BlockController::class, 'storeSubBlock'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_SUB_BLOCK);
    });

    Route::prefix('sub-blocks')->group(function () {
        Route::get('/{id}', [
            SubBlockController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_SUB_BLOCK);
        Route::put('/{id}', [
            SubBlockController::class, 'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_SUB_BLOCK);
        Route::delete('/{id}', [
            SubBlockController::class, 'destroy',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_SUB_BLOCK);
    });

    Route::prefix('crops')->group(function () {
        Route::get('/', [CropController::class, 'index'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_CROP);
        Route::post('/', [CropController::class, 'store'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_CROP);
        Route::get('/{id}', [CropController::class, 'show'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_CROP);
        Route::put('/{id}', [CropController::class, 'update'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CROP);
    });

    Route::prefix('cropables/{id}')->group(function () {
        Route::get('', [CropableController::class, 'getCropableDetail']);
        Route::put('', [CropableController::class, 'updateCropable']);
        Route::delete('', [CropableController::class, 'destroy']);
    });

    Route::prefix('fertilizers')->group(function () {
        Route::get('', [
            FertilizerController::class, 'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_FERTILIZER);
        Route::post('', [
            FertilizerController::class, 'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_FERTILIZER);
        Route::get('{id}', [
            FertilizerController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_FERTILIZER);
        Route::put('{id}', [
            FertilizerController::class, 'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_FERTILIZER);
    });

    Route::prefix('crop-life-cycles')->group(function () {
        Route::get('', [
            CropLifeCycleController::class, 'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CROP_LIFE_CYCLE);
        Route::post('', [
            CropLifeCycleController::class, 'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_CROP_LIFE_CYCLE);
        Route::get('/{id}', [
            CropLifeCycleController::class, 'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CROP_LIFE_CYCLE);
        Route::put('/{id}', [
            CropLifeCycleController::class, 'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CROP_LIFE_CYCLE);
        Route::delete('/{id}', [
            CropLifeCycleController::class, 'destroy',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_CROP_LIFE_CYCLE);
    });

    Route::get('/dashboard/udose-ags', [
        UdoseAgDashboardController::class, 'getUDoseAgDashboard',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_UDOSE_AG);

    Route::prefix('udose-ag-session-commands')->group(function () {
        Route::post('/{type}', [UdoseAgSessionCommandController::class, 'store'])->whereIn('type', ['start', 'stop'])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_UDOSE_AG_ARMED_COMMAND);
        Route::get('/{id}', [UdoseAgSessionCommandController::class, 'show'])->where('id', '[0-9]+')->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE_AG_ARMED_COMMAND);
    });
});
