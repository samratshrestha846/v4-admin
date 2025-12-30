<?php

use App\Constants\PermissionConstants;
use App\Http\Controllers\LabReport\LabReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('welcome');
})->name('login');
Route::get('lab-reports/{id}/downloads', [LabReportController::class, 'download'])
//    ->middleware('permission:'.PermissionConstants::PERMISSION_READ_LAB_REPORT)
//    ->middleware('signed')
    ->name('lab-report.download');
