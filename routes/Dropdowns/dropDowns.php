<?php

/**Dropdown Route List - Checks Client Credentials Grant for DIT Connect */

use App\Constants\PermissionConstants;
use App\Http\Controllers\LabSample\LabSampleController;
use App\Http\Controllers\LabSampleType\LabSampleTypeController;
use App\Http\Controllers\Referrer\ReferrerController;
use App\Http\Controllers\Supplement\SupplementController;
use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\CustomerController;
use Modules\Customer\Http\Controllers\CustomerPropertyController;
use Modules\Site\Http\Controllers\UBotSiteController;
use Modules\Site\Http\Controllers\UDoseSiteController;
use Modules\Site\Http\Controllers\V1\SiteController;

Route::middleware('auth:api')->group(function () {
    /**Dropdown Route List */
    Route::prefix('dropdown')->group(function () {
        Route::get('/referrers', [ReferrerController::class, 'dropdown']);
        Route::get('/customers', [
            CustomerController::class,
            'dropdown',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CUSTOMER);
        Route::get('customer-properties', [
            CustomerPropertyController::class,
            'dropdown',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_CUSTOMER_PROPERTY);
        Route::get('customer-properties/{id}/sites', [
            CustomerPropertyController::class,
            'customerPropertySitesDropdown',
        ]);
        Route::get('sites', [
            SiteController::class,
            'dropdown',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE);
        Route::get('lab-sample-types', [LabSampleTypeController::class, 'dropdown'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_READ_UDOSE
        );
        Route::get('udose-sites', [
            UDoseSiteController::class,
            'dropdown',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE);

        Route::get('ubot-sites', [UBotSiteController::class, 'dropdown'])->middleware(
            'permission:'.PermissionConstants::PERMISSION_READ_UBOT
        );
        Route::get('lab-samples', [LabSampleController::class, 'dropdown'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_SAMPLE);
        Route::get('/supplements', [SupplementController::class, 'dropdown']);
    });
});
/**----------------------------------------------------------------------------------- */
