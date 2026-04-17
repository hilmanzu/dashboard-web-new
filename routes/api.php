<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SurveyController;
use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\DashboardController;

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

Route::group(['middleware' => 'api', 'prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
});

Route::middleware('auth:api')->group(function () {
    // Survey Routes
    Route::get('/survey/response', [SurveyController::class, 'listNew']);
    Route::get('/survey/filled', [SurveyController::class, 'listFilled']);
    Route::get('/survey/response-answer/{id}', [SurveyController::class, 'detail']);
    Route::post('/survey/response-answer/{id}', [SurveyController::class, 'store']);
    Route::get('/survey/response-download/{id}', [SurveyController::class, 'download']);
    Route::delete('/survey/response-delete/{id}', [SurveyController::class, 'delete']);

    // Account Routes
    Route::post('/account/update-profile', [AccountController::class, 'updateProfile']);
    Route::post('/account/change-password', [AccountController::class, 'changePassword']);

    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/dashboard/update-year', [DashboardController::class, 'updateSurveyYear']);
    Route::get('/dashboard/keluhan', [DashboardController::class, 'getKeluhanData']);
    Route::get('/dashboard/lng-supply', [DashboardController::class, 'getLngProjection']);
    Route::get('/dashboard/energy-delivery', [DashboardController::class, 'getEnergyDelivery']);
    Route::get('/dashboard/bog', [DashboardController::class, 'getDataBog']);
    Route::get('/dashboard/lng-supply-chart', [DashboardController::class, 'getLngProjectionChart']);
    Route::get('/dashboard/energy-chart', [DashboardController::class, 'getEnergyChart']);
    Route::get('/dashboard/sts-chart', [DashboardController::class, 'getStsChart']);
    Route::get('/dashboard/bog-chart', [DashboardController::class, 'getBogChart']);
    Route::get('/dashboard/send-out-chart', [DashboardController::class, 'getSendOutChart']);
    Route::get('/dashboard/lng-supply-report', [DashboardController::class, 'lngProjectionReport']);
    Route::get('/dashboard/laytime-report', [DashboardController::class, 'laytimeReport']);
    Route::get('/dashboard/lng-nomination-report', [DashboardController::class, 'lngNominationReport']);
    Route::get('/dashboard/keluhan-report', [DashboardController::class, 'keluhanReport']);
    Route::get('/dashboard/administrasi-kontrak-report', [DashboardController::class, 'administrasiKontrakReport']);
});
