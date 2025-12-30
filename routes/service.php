<?php

use App\Http\Controllers\LabSample\LabSampleController;
use App\Http\Controllers\LabSampleType\LabSampleTypeController;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\PasswordResetController;
use Modules\Customer\Http\Controllers\CustomerController;
use Modules\Customer\Http\Controllers\CustomerPropertyController;
use Modules\Device\Http\Controllers\DeviceController;
use Modules\Site\Http\Controllers\UDoseSiteController;

Route::group(['prefix' => 'services', 'middleware' => 'client'], static function () {
    Route::prefix('dropdown')->group(function () {
        Route::get('/devices', [DeviceController::class, 'dropdown']);
        Route::get('/customers', [CustomerController::class, 'dropdown']);
        Route::get('customer-properties', [CustomerPropertyController::class, 'dropdown']);
        Route::get('customer-properties/{id}/sites',
            [CustomerPropertyController::class, 'customerPropertySitesDropdown']);
        Route::get('lab-sample-types', [LabSampleTypeController::class, 'dropdown']);
        Route::get('udose-sites', [UDoseSiteController::class, 'dropdown']);
        Route::post('lab-samples', [LabSampleController::class, 'store']);
    });

    Route::post('udose-sites', [UDoseSiteController::class, 'store'])->middleware(['user.impersonate']);
    Route::put('udose-sites/{id}', [UDoseSiteController::class, 'update'])->middleware(['user.impersonate']);
    Route::patch('udose-sites/{id}', [UDoseSiteController::class, 'updatePatch'])->middleware(['user.impersonate']);
    Route::post('forgot-password', [PasswordResetController::class, 'forgotPasswordM2M']);
});
