<?php

require_once __DIR__.'/Dropdowns/dropDowns.php';
require_once __DIR__.'/Dashboard/dashboard.php';
require_once __DIR__.'/service.php';

use App\Constants\PermissionConstants;
use App\Http\Controllers\AssetUsageReport\AssetUsageReportController;
use App\Http\Controllers\Auth\ClientLoginController;
use App\Http\Controllers\CeresTag\CeresTagAlertController;
use App\Http\Controllers\CeresTag\CeresTagController;
use App\Http\Controllers\CeresTag\CeresTagObservationController;
use App\Http\Controllers\CeresTag\CeresTagPFIDailySummaryController;
use App\Http\Controllers\CeresTag\CeresTagWebhookController;
use App\Http\Controllers\ConfigurationSet\ConfigurationSetController;
use App\Http\Controllers\CustomerSubscription\CustomerSubscriptionController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\EmailLog\EmailLogController;
use App\Http\Controllers\File\AwsFileController;
use App\Http\Controllers\HealthCheck\HealthCheckController;
use App\Http\Controllers\LabReport\LabReportController;
use App\Http\Controllers\LabReport\LabReportImportController;
use App\Http\Controllers\LabSample\LabSampleController;
use App\Http\Controllers\LabSampleType\LabSampleTypeController;
use App\Http\Controllers\LabTestParam\LabTestParamController;
use App\Http\Controllers\LabTestResult\LabTestResultController;
use App\Http\Controllers\Livestock\LivestockController;
use App\Http\Controllers\Log\LogController;
use App\Http\Controllers\MapLayer\MapLayerController;
use App\Http\Controllers\News\NewsController;
use App\Http\Controllers\NotificationSetting\NotificationSettingController;
use App\Http\Controllers\NutrientCalculator\NutrientCalculatorController;
use App\Http\Controllers\Optiweigh\OptiweighController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Permission\PermissionController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Referrer\ReferrerController;
use App\Http\Controllers\Region\RegionController;
use App\Http\Controllers\Reports\FeedAnalysisController;
use App\Http\Controllers\Role\RoleController;
use App\Http\Controllers\Sale\SaleController;
use App\Http\Controllers\ServiceLog\ServiceLogController;
use App\Http\Controllers\SiteActivity\SiteActivityController;
use App\Http\Controllers\SiteFollowUp\SiteFollowUpController;
use App\Http\Controllers\Supplement\SupplementController;
use App\Http\Controllers\Supplement\SupplementNutrientController;
use App\Http\Controllers\Tag\TagController;
use App\Http\Controllers\TransportEmission\TransportEmissionController;
use App\Http\Controllers\UserPreference\UserPreferenceController;
use App\Http\Controllers\WaterPressure\WaterPressureController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\CustomerPropertyController;
use Modules\Site\Http\Controllers\SitePrimeSchedules\SitePrimeScheduleController;
use Modules\Site\Http\Controllers\SiteSupplementController;
use Modules\Site\Http\Controllers\Udose\TwentyFourHourlyController;
use Modules\Site\Http\Controllers\UDoseSiteController;

// use App\Http\Controllers\Device\DeviceController;
// use App\Http\Controllers\DoserUsage\DoserUsageController;

// use App\Http\Controllers\StockType\StockTypeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Authenticated Route List
Route::middleware('auth:api')->group(function () {
    Route::get('/cerestag/account-identifiers', [CustomerPropertyController::class, 'getCeresTagListByUser']);
    /** ------------------------------------------------------------------------------------------------ */

    /** Dashboard */
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('/customer/dashboard/cost-nutrient-analytics', [DashboardController::class, 'customerDashboard']);
    Route::get('/customer/dashboard/counts', [DashboardController::class, 'dashboardCounts']);
    Route::get('/customer/site-locations', [DashboardController::class, 'siteLocations']);
    /** ------------------------------------------------------------------------------------------------ */

    /** Notification Setting Route List */
    Route::prefix('notification-settings')->group(function () {
        Route::post('/', [NotificationSettingController::class, 'update']);
    });
    /** ------------------------------------------------------------------------------------------------ */

    /** Logs Route List */
    Route::prefix('logs')->group(function () {
        Route::get(
            '/',
            [LogController::class, 'index']
        )->middleware('permission:'.PermissionConstants::PERMISSION_READ_LOG);
        Route::post(
            '/',
            [LogController::class, 'store']
        )->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_LOG);
    });

    /** ------------------------------------------------------------------------------------------------ */

    /** FeedAnalysis Route List */
    Route::get('supplement-feed-analysis', [FeedAnalysisController::class, 'index']);
    Route::get('seed-feed-analysis-records', [FeedAnalysisController::class, 'seedFeedAnalysisForSites']);

    /** ------------------------------------------------------------------------------------------------ */

    /** Region Route List */
    Route::group(['prefix' => 'regions'], function () {
        Route::get('/', [RegionController::class, 'index']);
    });

    /** ------------------------------------------------------------------------------------------------ */

    /** Site Activity Route List */
    Route::group(['prefix' => 'site-activities'], function () {
        Route::get('/', [
            SiteActivityController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE);
    });
    /** ------------------------------------------------------------------------------------------------ */

    /** Laboratory Route List */
    Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_SAMPLE_TYPE)->group(function () {
        Route::get('/lab-sample-types', [LabSampleTypeController::class, 'index']);
        Route::get('/lab-sample-types/{id}', [LabSampleTypeController::class, 'show']);
    });
    Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_TEST_PARAM)->group(function () {
        Route::get('/lab-test-params', [LabTestParamController::class, 'index']);
        Route::get('/lab-test-params/{id}', [LabTestParamController::class, 'index']);
    });
    Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_TEST_RESULT)->group(function () {
        Route::get('lab-test-results', [LabTestResultController::class, 'index']);
        Route::get('lab-test-results/{id}', [LabTestResultController::class, 'show']);
        Route::patch('lab-test-results/{id}', [LabTestResultController::class, 'updatePatch']);
    });

    Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_SAMPLE)->group(function () {
        Route::get('lab-samples', [LabSampleController::class, 'index']);
        Route::get('lab-samples/{id}', [LabSampleController::class, 'show']);
    });

    Route::get('published-lab-samples', [LabSampleController::class, 'labSampleList']);
    Route::get('published-lab-samples/{id}', [LabSampleController::class, 'labSampleDetails']);

    Route::post('lab-samples', [
        LabSampleController::class,
        'store',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_LAB_SAMPLE);
    Route::post('lab-samples/{id}', [
        LabSampleController::class,
        'update',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_LAB_SAMPLE);

    Route::post('lab-test-results', [
        LabTestResultController::class,
        'store',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_LAB_TEST_RESULT);
    Route::put('lab-test-results/{id}', [
        LabTestResultController::class,
        'update',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_LAB_TEST_RESULT);
    /** ------------------------------------------------------------------------------------------------ */

    /** Health Checks Route List */
    Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_HEALTH_CHECK)->group(function () {
        Route::get('health-checks/summary', [HealthCheckController::class, 'results']);
    });

    /** ------------------------------------------------------------------------------------------------ */

    /** Role Route List */
    Route::get(
        'roles', [RoleController::class, 'index']
    )->middleware('permission:'.PermissionConstants::PERMISSION_READ_ROLE);
    Route::get('permissions', [
        PermissionController::class,
        'index',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_EXPLICIT_PERMISSION);

    Route::get('roles/{id}/permissions', [
        App\Http\Controllers\Auth\PermissionController::class,
        'index',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_ROLE_PERMISSION);
    Route::post('roles/{id}/permissions', [
        App\Http\Controllers\Auth\PermissionController::class,
        'store',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_ROLE_PERMISSION);

    Route::post('permissions/users/explicit', [
        PermissionController::class,
        'assignExplicitPermission',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_EXPLICIT_PERMISSION);
    /** ------------------------------------------------------------------------------------------------ */

    /**Water Pressure */
    Route::group(['prefix' => 'water-pressure'], function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_WATER_PRESSURE)->group(function () {
            Route::get('/', [WaterPressureController::class, 'index']);
            Route::get('/{id}', [WaterPressureController::class, 'show']);
        });
        Route::post('/', [
            WaterPressureController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_WATER_PRESSURE);
        Route::put('/{id}', [
            WaterPressureController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_WATER_PRESSURE);
    });

    /**--------------------------------------------------------------------- */

    /** User Preferences Route */
    Route::post('users/{userId}/user-preferences', [UserPreferenceController::class, 'update']);
    /**----------------------------------------------------------------------------------- */

    /** Transport Emission Route */
    Route::group(['prefix' => 'transport-emissions'], function () {
        Route::get('/', [
            TransportEmissionController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_TRANSPORT_EMISSION);
        Route::post('/', [
            TransportEmissionController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_TRANSPORT_EMISSION);
        Route::put('/{id}', [
            TransportEmissionController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_TRANSPORT_EMISSION);
    });
    /**----------------------------------------------------------------------------------- */

    /**Customer Subscription */
    Route::prefix('customer-subscriptions')->group(function () {
        Route::post('/', [
            CustomerSubscriptionController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_CUSTOMER_SUBSCRIPTION);
    });
    /** --------------------------------------------------------------------------------- */

    /**News */
    Route::prefix('news')->group(function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_NEWS)->group(function () {
            Route::get('', [NewsController::class, 'index']);
            Route::get('/{id}', [NewsController::class, 'show']);
        });
        Route::post(
            '', [NewsController::class, 'store']
        )->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_NEWS);
        Route::put(
            '/{id}', [NewsController::class, 'update']
        )->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_NEWS);
        Route::delete(
            '/{id}', [
                NewsController::class,
                'destroy',
            ]
        )->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_NEWS);
    });
    /** --------------------------------------------------------------------------------- */

    /**Configuration Set*/
    Route::prefix('configuration-sets')->group(function () {
        Route::get('/', [ConfigurationSetController::class, 'index']);
    });

    /**Tags */
    Route::prefix('tags')->group(function () {
        Route::get('/tag-types', [TagController::class, 'getTagTypes']);
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_TAG)->group(function () {
            Route::get('/', [TagController::class, 'index']);
            Route::get('/{id}', [TagController::class, 'show']);
        });
        Route::post(
            '/', [TagController::class, 'store']
        )->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_TAG);
        Route::put(
            '/{id}', [TagController::class, 'update']
        )->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_TAG);
        Route::delete(
            '/{id}', [TagController::class, 'destroy']
        )->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_TAG);
    });
    /**----------------------------------------------------------------------------------- */

    /**Optiweigh Route List */
    Route::prefix('kpis')->group(function () {
        Route::prefix('/optiweighs')->group(function () {
            Route::get('/{customerPropertyId}/weight-charts', [OptiweighController::class, 'getWeightChartKpis']);
            Route::get(
                '/{customerPropertyId}/weight-distributions', [OptiweighController::class, 'getWeightDistributionKpis']
            );
        });
        Route::prefix('/dashboard')->group(function () {
            Route::get('/counts', [DashboardController::class, 'getDashboardCounts']);
        });
        Route::get('/dashboard/udose-sites', [UDoseSiteController::class, 'kpis']);
    });
    /**----------------------------------------------------------------------------------- */

    /**Sale Route List */
    Route::prefix('sales')->group(function () {
        Route::get('/', [SaleController::class, 'index']);
        Route::post('/', [SaleController::class, 'store']);
        Route::put('/{id}', [SaleController::class, 'update']);
        Route::get('/{id}', [SaleController::class, 'show']);
    });
    /**----------------------------------------------------------------------------------- */

    /**Referrer Route List */
    Route::prefix('referrers')->group(function () {
        Route::get('', [
            ReferrerController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_REFERRER);
        Route::post('', [
            ReferrerController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_REFERRER);
        Route::post('/{id}', [
            ReferrerController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_REFERRER);
        Route::get('/{id}', [
            ReferrerController::class,
            'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_REFERRER);
        Route::get('/{id}/contracts', [ReferrerController::class, 'contractList']);
        Route::get('/{id}/customers', [ReferrerController::class, 'customerList']);
        Route::get('/{id}/sales', [ReferrerController::class, 'saleList']);
        Route::get('/{id}/payments', [ReferrerController::class, 'paymentList']);
    });
    /**----------------------------------------------------------------------------------- */

    /**Payment Route List */
    Route::prefix('payments')->group(function () {
        Route::get('/', [
            PaymentController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_PAYMENT);
        Route::post('/', [
            PaymentController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_PAYMENT);
        Route::put('/{id}', [
            PaymentController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_PAYMENT);
        Route::get('/{id}', [
            PaymentController::class,
            'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_PAYMENT);
        Route::delete('/{id}', [
            PaymentController::class,
            'destroy',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_PAYMENT);
    });
    /** ------------------------------------------------------------------------------------------------ */
    Route::get('/file-paths', [AwsFileController::class, 'getAwsTemporaryFileUrl']);

    /** Supplement Route List */
    Route::prefix('supplements')->group(function () {
        Route::post('/', [SupplementController::class, 'store'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_CREATE_SUPPLEMENT
        );
        Route::get('/{id}', [SupplementController::class, 'show'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_READ_SUPPLEMENT
        );
        Route::put('/{id}', [SupplementController::class, 'update'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT
        );
    });

    Route::prefix('/supplement-nutrients')->group(function () {
        Route::get('/', [SupplementNutrientController::class, 'index'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_READ_SUPPLEMENT_NUTRIENT
        );

        Route::get(
            '/non-methane-reducers',
            [SupplementNutrientController::class, 'nonMethaneReducer']
        )->middleware('permission:'.PermissionConstants::PERMISSION_READ_SUPPLEMENT_NUTRIENT);
        Route::get(
            '/methane-reducers',
            [SupplementNutrientController::class, 'methaneReducer']
        )->middleware('permission:'.PermissionConstants::PERMISSION_READ_SUPPLEMENT_NUTRIENT);

        Route::get(
            '{id}',
            [SupplementNutrientController::class, 'show']
        )->middleware('permission:'.PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT_NUTRIENT);

        Route::post('', [SupplementNutrientController::class, 'store'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_CREATE_SUPPLEMENT_NUTRIENT
        );
        Route::put(
            '{id}',
            [SupplementNutrientController::class, 'update']
        )->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT_NUTRIENT);
        Route::delete(
            '{id}',
            [SupplementNutrientController::class, 'delete']
        )->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_SUPPLEMENT_NUTRIENT);
    });

    /** Exports Route List */
    Route::prefix('export')->group(function () {
        Route::get('/lab-test-results', [LabTestResultController::class, 'export']);
        Route::get('/udose-lists', [UDoseSiteController::class, 'export']);
        Route::get('/asset-usage-reports', [AssetUsageReportController::class, 'export']);
    });

    /** Lab Reports Route List */
    Route::prefix('lab-reports')->group(function () {
        Route::get('/published', [
            LabReportController::class,
            'labReportList',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_PUBLISHED_LAB_REPORT);
        Route::get('/{id}/published', [
            LabReportController::class,
            'labReportDetails',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_PUBLISHED_LAB_REPORT);
        Route::get('/unread-notification', [LabReportController::class, 'unreadNotification']);
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_REPORT)->group(function () {
            Route::get('/', [LabReportController::class, 'index']);
            Route::get('/{id}', [LabReportController::class, 'show']);
        });
        Route::post('/', [
            LabReportController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_LAB_REPORT);
        Route::put('/{id}', [
            LabReportController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_LAB_REPORT);
        Route::patch('/{id}', [
            LabReportController::class,
            'updatePatch',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_LAB_REPORT);
        Route::get('/{id}/downloads', [
            LabReportController::class,
            'download',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_REPORT);
    });

    Route::prefix('ceres-tags')->group(function () {
        Route::post('fetch-ceres-tag-details', [
            CeresTagController::class,
            'fetchCeresTagDetails',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_FETCH_CERES_TAG);
        Route::get('', [
            CeresTagController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::get('{id}/alerts', [
            CeresTagAlertController::class,
            'ceresTagByCustomerId',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::get('{id}/pfi-daily-summaries', [
            CeresTagPFIDailySummaryController::class,
            'listByCeresTagID',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::get('{id}/pfi-daily-summary-histograms', [
            CeresTagPFIDailySummaryController::class,
            'getHistogramByCeresTagId',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::get('{id}/herd-pfi-daily-summaries', [
            CeresTagPFIDailySummaryController::class,
            'herdPFIDailySummaryHistogram',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::get('{id}', [
            CeresTagController::class,
            'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::post('{esn}/history-retrievals', [
            CeresTagController::class,
            'requestForHistory',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_CERES_TAG);
        Route::patch('{ceres_tag_id}/animal-updates', [
            CeresTagController::class,
            'updateCeresTagLastAnimalUpdatedAt',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CERES_TAG_ANIMAL_UPDATE);
        Route::get('{id}/observations', [
            CeresTagObservationController::class,
            'ceresTagObservationListByTagId',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::get('{id}/observation-histories', [
            CeresTagObservationController::class,
            'ceresTagObservationHistoryListByTagId',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
        Route::get('{id}/observations/export', [
            CeresTagObservationController::class,
            'export',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);
    });
    Route::get('ceres-tag/observations', [
        CeresTagObservationController::class,
        'index',
    ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CERES_TAG);

    Route::prefix('site-follow-ups')->group(function () {
        Route::post('', [
            SiteFollowUpController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_SITE_FOLLOWUP);
        Route::put('/{id}', [
            SiteFollowUpController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_SITE_FOLLOWUP);
    });

    Route::prefix('service-logs')->group(function () {
        Route::post('', [
            ServiceLogController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_SITE_SERVICE_LOG);
        Route::put('/{id}', [
            ServiceLogController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_SITE_SERVICE_LOG);
    });

    Route::prefix('email-logs')->group(function () {
        Route::get('', [
            EmailLogController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_EMAIL_LOGS);
        Route::get('/{id}', [
            EmailLogController::class,
            'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_EMAIL_LOGS);
        Route::get('/onboarding/{customerId}', [
            EmailLogController::class,
            'listByCustomerId',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_EMAIL_LOGS);
    });

    Route::prefix('livestocks')->group(function () {
        Route::get('', [
            LivestockController::class,
            'index',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_LIVESTOCK);
        Route::post('', [
            LivestockController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_LIVESTOCK);
        Route::put('/{id}', [
            LivestockController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_LIVESTOCK);
        Route::get('/{id}', [
            LivestockController::class,
            'show',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_LIVESTOCK);
    });

    Route::prefix('udose-sites/{id}/supplements')->group(function () {
        Route::get('/', [SiteSupplementController::class, 'index']);
        Route::post('/', [SiteSupplementController::class, 'store']);
    });

    /**
     * Site Prime Schedule Route List
     */
    Route::prefix('udose-sites/{siteId}/prime-schedules')->group(function () {
        Route::get('/', [SitePrimeScheduleController::class, 'index'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_READ_SITE_PRIME_SCHEDULE
        )
            ->where('siteId', '[0-9]+');
        Route::put('/', [SitePrimeScheduleController::class, 'update'])
            ->where('siteId', '[0-9]+')
            ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_SITE_PRIME_SCHEDULE);
        Route::delete('/', [SitePrimeScheduleController::class, 'destroy'])
            ->where('siteId', '[0-9]+')
            ->middleware('permission:'.PermissionConstants::PERMISSION_DELETE_SITE_PRIME_SCHEDULE);
    });

    /**
     * Nutrient Calculator Route List
     */
    // For mobile to be removed later
    Route::get('nutrient-calculators', [NutrientCalculatorController::class, 'index']);
    Route::post('cost-feed-calculators', [NutrientCalculatorController::class, 'calculateCostFeed']);

    // New
    Route::get('nutritional-cost-analysis', [NutrientCalculatorController::class, 'index']);
    Route::post('dose-rate-calculators', [NutrientCalculatorController::class, 'doseRateCalculators']);
    /** ------------------------------------------------------------------------------------------------ */
});

/** Supplement Route List */
Route::prefix('supplements')->group(function () {
    Route::get('/', [SupplementController::class, 'index']);
    Route::get('/all/YECQRGGrYw7pkHn6', [SupplementController::class, 'getSupplementsForScreenApp']);
});

/** ------------------------------------------------------------------------------------------------ */

/** ---------------------------------------------------------------------- */
Route::post('lab-reports/results/imports', [LabReportImportController::class, 'import']);

/** ----------------------------------- ----------------------------------- */
Route::get('/map-layers', [MapLayerController::class, 'index']);
Route::get(
    'customer-properties/{id}/map-layers',
    [MapLayerController::class, 'getMapLayersByCustomerId']
);
Route::get(
    'customer-properties/{customer_property_id}/map-layers/{map_layer_id}/coordinates',
    [MapLayerController::class, 'getCoordinates']
);

Route::get(
    'kpi/customer-properties/{id}/rainfall', [TwentyFourHourlyController::class, 'rainFallByCustomerPropertyId']
);

Route::post('client/token', [ClientLoginController::class, 'token']);

/**
 * The endpoint is used to accept webhook from ceresTag
 */
Route::post('animal-observations/alerts', [CeresTagWebhookController::class, 'alertWebhook']);
Route::post('animal-observations/histories', [CeresTagWebhookController::class, 'historyWebhook']);
Route::post('animal-observations/pfi-daily-summaries', [CeresTagWebhookController::class, 'pastureFeedIntakeWebhook']);

Route::get('ceres-tag-observations', [CeresTagObservationController::class, 'index']);
Route::get('dropdown/products', [ProductController::class, 'dropdown']);
Route::post('/calculate-feed-analysis', [ProductController::class, 'calculateFeedAnalysis']);
