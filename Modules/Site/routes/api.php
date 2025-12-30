<?php

use App\Constants\PermissionConstants;
use App\Http\Controllers\TransportEmissionTracker\TransportEmissionTrackerController;
use Illuminate\Support\Facades\Route;
use Modules\Site\Http\Controllers\Reports\UDoseReportController;
use Modules\Site\Http\Controllers\SiteController;
use Modules\Site\Http\Controllers\UBotSiteController;
use Modules\Site\Http\Controllers\Udose\TwentyFourHourlyController;
use Modules\Site\Http\Controllers\Udose\UdoseController;
use Modules\Site\Http\Controllers\UDoseSiteController;

Route::middleware('auth:api')->group(function () {
    /** Sites Route List */
    Route::prefix('sites')->group(function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE)->group(function () {
            Route::get('', [SiteController::class, 'index']);
            Route::get('/dashboard', [SiteController::class, 'siteDashboard']);
            Route::get('/{id}', [SiteController::class, 'show']);

            Route::get('/{id}/udose-record-summary', [SiteController::class, 'udoseSummary']);
            Route::get('/{id}/battery-solar-voltage', [SiteController::class, 'batterySolarVoltage']);
            Route::get('/{id}/conductivity', [SiteController::class, 'conductivity']);
            Route::get('/{id}/nutrient-usage', [SiteController::class, 'nutrientUsage']);
            Route::get('/{id}/twenty-four-hour-usage', [TwentyFourHourlyController::class, 'index']);
            Route::get('/{id}/udose-record-hours', [SiteController::class, 'udoseRecordHours']);
            Route::get('/{id}/udose-record-settings', [UdoseController::class, 'settings']);
            Route::get('/{id}/supplement-usage-summary', [UdoseController::class, 'supplementUsageForecast']);
        });

        Route::get('/{id}/rainfall', [TwentyFourHourlyController::class, 'rainfall']);
        Route::put('/{id}/update-device-settings', [
            UdoseController::class,
            'updateSetting',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_UDOSE_SETTING);
        Route::put('{id}/device/status', [UdoseController::class, 'updateDeviceStatus']);
        Route::get('/{id}/alarms', [SiteController::class, 'alarmHistory']);
        //        Route::get('/{id}/carbon-credits', [CarbonCreditController::class, 'carbonCredits']);

        Route::get('/{id}/transport-emission-trackers', [TransportEmissionTrackerController::class, 'index']);
        Route::post('/{id}/transport-emission-trackers', [TransportEmissionTrackerController::class, 'store']);
        Route::put(
            '/{id}/transport-emission-trackers/{trackerId}', [TransportEmissionTrackerController::class, 'update']
        );
    });
    Route::get('/credit-types', [SiteController::class, 'creditTypes']);
    Route::get('/udose-sites/{udoseId}/daily-summary', [TwentyFourHourlyController::class, 'dailySummary']);

    /** UDose Sites Route List */
    Route::prefix('udose-sites')->group(function () {
        Route::get('/', [
            UDoseSiteController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE);
        Route::post('/', [
            UDoseSiteController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_UDOSE);
        Route::put('/{id}', [
            UDoseSiteController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_UDOSE);
        Route::patch('/{id}/site-animal-demographics', [
            UDoseSiteController::class,
            'updateSiteAnimalDemographics',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_SITE_ANIMAL_DEMOGRAPHICS);
        Route::get('/{id}', [
            UDoseSiteController::class,
            'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE);
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE)->group(function () {
            Route::get('/{id}/udose-record-summary', [UDoseSiteController::class, 'udoseSummary']);
            Route::get('/{id}/battery-solar-voltage', [UDoseSiteController::class, 'batterySolarVoltage']);
            Route::get('/{id}/conductivity', [UDoseSiteController::class, 'conductivity']);
            Route::get('/{id}/nutrient-usage', [UDoseSiteController::class, 'nutrientUsage']);
            Route::get('/{id}/twenty-four-hour-usage', [TwentyFourHourlyController::class, 'getAllBySiteId']);
            Route::get('/{id}/udose-record-hours', [UDoseSiteController::class, 'udoseRecordHours']);
            Route::get('/{id}/udose-record-settings', [UDoseSiteController::class, 'uDoseSettings']);
            Route::get('/{id}/supplement-usage-summary', [UDoseSiteController::class, 'supplementUsageForecast']);
            Route::get('/{id}/site-follow-ups', [
                UDoseSiteController::class, 'siteFollowUps',
            ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_SITE_FOLLOWUP);
            Route::get('/{id}/site-follow-ups/{followUpId}', [
                UDoseSiteController::class, 'siteFollowUpDetails',
            ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_SITE_FOLLOWUP);
            Route::get('/{id}/service-logs', [
                UDoseSiteController::class, 'serviceLogs',
            ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_SITE_SERVICE_LOG);
            Route::get('/{id}/service-logs/{serviceLogId}', [
                UDoseSiteController::class, 'serviceLogDetails',
            ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_SITE_SERVICE_LOG);
        });

        Route::get('/{id}/rainfall', [TwentyFourHourlyController::class, 'rainFallBySiteId']);

        Route::get('/{id}/health-checks', [UDoseSiteController::class, 'showHealthCheck'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_HEALTH_CHECK);
        Route::post('/{id}/health-check-settings', [UDoseSiteController::class, 'storeHealthCheckSettings'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_HEALTH_CHECK_SETTING);
        Route::get('/{id}/health-check-settings', [UDoseSiteController::class, 'showHealthCheckSettings'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_HEALTH_CHECK_SETTING);
    });

    /** uBOT Route List */
    Route::prefix('ubot-sites')->group(function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_UBOT)->group(function () {
            Route::get('/', [UBotSiteController::class, 'index']);
            Route::get('/{id}', [UBotSiteController::class, 'show']);
        });
        Route::post('/', [UBotSiteController::class, 'store'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_CREATE_UBOT
        );
        Route::put('/{id}', [UBotSiteController::class, 'update'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_UPDATE_UBOT
        );
        Route::get('/{id}/ubot-record-summary', [UBotSiteController::class, 'ubotSummary']);
        Route::get('/{id}/cumulative-rainfalls', [UBotSiteController::class, 'ubotCumulativeRainfall']);
        Route::get('/{id}/hourly-rainfalls', [UBotSiteController::class, 'ubotHourlyRainfall']);
        Route::get('/{id}/site-follow-ups', [UDoseSiteController::class, 'siteFollowUps']);
        Route::get('/{id}/site-follow-ups/{followUpId}', [UDoseSiteController::class, 'siteFollowUpDetails']);
    });

    /** Udose Record Export */
    Route::get('/reports/udose', [
        UDoseReportController::class,
        'exportUdoseReport',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_DOWNLOAD_REPORT);

    Route::get('/export/udose-hourly-messages', [
        UDoseSiteController::class,
        'exportUDoseSiteHourlyData',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_DOWNLOAD_REPORT);

    /** Udose Record Export */
    Route::get('/batches/{id}/progresses', [
        UDoseReportController::class,
        'getExportBatchProgress',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_DOWNLOAD_REPORT);
});
