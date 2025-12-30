<?php

use App\Http\Controllers\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;
use Modules\Site\Http\Controllers\UDoseSiteController;

Route::middleware('auth:api')->group(function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('udose-sites', [UDoseSiteController::class, 'dashboard']);
        Route::get('unified', [DashboardController::class, 'unifiedDashboard']);
    });
});
