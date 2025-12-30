<?php

use App\Constants\PermissionConstants;
use Illuminate\Support\Facades\Route;
use Modules\Site\Http\Controllers\V2\SiteController;

Route::middleware('auth:api')->group(function () {
    /** Sites Route List */
    Route::prefix('sites')->group(function () {
        Route::get('/', [SiteController::class, 'index'])->middleware('permission:'.PermissionConstants::PERMISSION_READ_UDOSE);
    });
});
