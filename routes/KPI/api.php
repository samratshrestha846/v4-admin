<?php

use App\Http\Controllers\Referrer\ReferrerController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    Route::get('referrers/{id}/customer-counts', [ReferrerController::class, 'customerCount']);
});
