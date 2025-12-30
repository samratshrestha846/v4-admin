<?php

use App\Constants\PermissionConstants;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\ChangePasswordController;
use Modules\Auth\Http\Controllers\LoginController;
use Modules\Auth\Http\Controllers\LoginPlatformController;
use Modules\Auth\Http\Controllers\LogoutController;
use Modules\Auth\Http\Controllers\PasswordResetController;
use Modules\Auth\Http\Controllers\PermissionController;
use Modules\Auth\Http\Controllers\RoleController;
use Modules\Auth\Http\Controllers\UserController;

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

Route::get('/permissions', [PermissionController::class, 'index']);
Route::post('login', [LoginController::class, 'login']);
Route::post('cerestag/login', [LoginController::class, 'ceresTagLogin']);
Route::post('token/refresh', [LoginController::class, 'refreshToken']);
Route::post('login/one-time-code/{token}', [LoginController::class, 'verifyOneTimeCode']);
Route::post('/password/forget', [PasswordResetController::class, 'forgotPassword']);
Route::post('/password/reset', [PasswordResetController::class, 'reset']);
Route::post('/change-password', [ChangePasswordController::class, 'changePassword']);

Route::middleware(['auth:api', 'platform'])
    ->group(function () {
        Route::get('/auth/me', [LoginController::class, 'me']);
        Route::get('auth/multi-platform/me', [LoginController::class, 'multiPlatformMe']);
        Route::post('logout', [LogoutController::class, 'logout']);
        Route::post('/password/change', [ChangePasswordController::class, 'change']);

        /** Users Route List */
        Route::prefix('users')->group(function () {
            Route::middleware('permission:'.PermissionConstants::PERMISSION_READ_USER)->group(function () {
                Route::get('', [UserController::class, 'index']);
                Route::get('/{id}', [UserController::class, 'show']);
            });
            Route::post('/profile-picture/update', [UserController::class, 'updateProfilePicture']);
            Route::post('/', [UserController::class, 'store'])
                ->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_USER);
            Route::put('/{id}', [UserController::class, 'update'])
                ->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_USER);
            Route::patch('/{id}', [UserController::class, 'updateStatus'])
                ->middleware('permission:'.PermissionConstants::PERMISSION_DEACTIVATE_USER);
            Route::post('/{id}/password/reset', [PasswordResetController::class, 'forceReset'])->middleware('permission:'.PermissionConstants::PERMISSION_RESET_USER_PASSWORD);
        });

        Route::get('dropdown/users', [UserController::class, 'dropdown'])
            ->middleware('permission:'.PermissionConstants::PERMISSION_READ_USER);

        Route::prefix('roles')->group(function () {
            Route::get('', [RoleController::class, 'index'])->middleware('permission:'.PermissionConstants::PERMISSION_READ_ROLE);
            Route::post('', [RoleController::class, 'store'])->middleware('permission:'.PermissionConstants::PERMISSION_CREATE_ROLE);
            Route::put('/{id}', [RoleController::class, 'update'])->where('id', '[0-9]+')->middleware('permission:'.PermissionConstants::PERMISSION_UPDATE_ROLE);
            Route::get('/{id}', [RoleController::class, 'show'])->where('id', '[0-9]+')->middleware('permission:'.PermissionConstants::PERMISSION_READ_ROLE);
        });
    });

/**  LoginPlatformRepository Route List */
Route::prefix('login-platform')->group(function () {
    Route::get('/', [LoginPlatformController::class, 'index']);
});

/**
 * Create user for neville
 */
Route::post('/create-neville-user', [UserController::class, 'createNevilleUser']);
