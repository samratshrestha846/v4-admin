<?php

use App\Constants\PermissionConstants;
use App\Http\Controllers\CeresTag\CeresTagController;
use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\CreditAccountController;
use Modules\Customer\Http\Controllers\CreditAccountPublicController;
use Modules\Customer\Http\Controllers\CustomerController;
use Modules\Customer\Http\Controllers\CustomerPropertyController;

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

// Public routes (no authentication required)
Route::post('/credit-accounts/{token}', [CreditAccountPublicController::class, 'store']);

Route::middleware('auth:api')->group(function () {

    /** Customer Route List */
    Route::group(['prefix' => 'customers'], function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_CUSTOMER)->group(function () {
            Route::get('/', [CustomerController::class, 'index']);
            Route::get('/{id}', [CustomerController::class, 'show']);
        });
        Route::post('/', [CustomerController::class, 'store'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_CUSTOMER);
        Route::put('{id}', [CustomerController::class, 'update'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CUSTOMER);
        Route::post('/{id}/send-onboarding-emails', [CustomerController::class, 'sendOnboardingEmail']);

        Route::get('/{id}/credit-accounts/send-link', [CreditAccountController::class, 'sendLink']);
        Route::get('/{id}/credit-accounts', [CreditAccountController::class, 'show']);
    });

    /** Customer Property Route List */
    Route::group(['prefix' => 'customer-properties'], function () {
        Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_CUSTOMER_PROPERTY)->group(function () {
            Route::get('/', [CustomerPropertyController::class, 'index']);
            Route::get('{id}', [CustomerPropertyController::class, 'show']);
        });
        Route::post('/', [
            CustomerPropertyController::class,
            'store',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_CUSTOMER_PROPERTY);
        Route::put('{id}', [
            CustomerPropertyController::class,
            'update',
        ])->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CUSTOMER_PROPERTY);
        Route::get('/{id}/geo-locations', [CustomerPropertyController::class, 'geoLocation']);
        Route::get('/{id}/lab-results', [CustomerPropertyController::class, 'labResultList']);
        Route::get('/{id}/ceres-tags', [CeresTagController::class, 'ceresTagByCustomerId']);
        Route::post('/{id}/ceres-tag-settings', [CustomerPropertyController::class, 'updateCeresTagSettings'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CERES_TAG_ALERT_NOTIFICATION_SETTING);
        Route::put('/{id}/ceres-tag-settings', [CustomerPropertyController::class, 'updateCeresTagSettings'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_CERES_TAG_ALERT_NOTIFICATION_SETTING);
        Route::get('/{id}/agriwebb-livestocks', [CustomerPropertyController::class, 'getAgriWebbLivestocks']);
    });
    Route::get('/export/customer-properties/{id}/agriwebb-livestocks',
        [CustomerPropertyController::class, 'exportAgriWebbLivestocks']);
    Route::get('customer-properties-setting-key', [CustomerPropertyController::class, 'getSettingKey']);

    /**
     * Credit Account
     */
    Route::prefix('credit-accounts')->group(function () {
        Route::get('/{id}/resend-link', [CreditAccountController::class, 'resendLink']);
        Route::put('/{id}', [CreditAccountController::class, 'update']);
    });
});
