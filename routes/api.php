<?php

use App\Http\Controllers\Api\Auth\UserController;
use App\Http\Controllers\Api\Tixstock\Ltg\LtgAutomationController;
use App\Http\Controllers\Api\Tixstock\Ftn\FtnAutomationController;
use App\Http\Controllers\Api\Tixstock\Ltg\LtgTixstockController;
use App\Http\Controllers\Api\Tixstock\Ftn\FtnTixstockController;
use App\Http\Controllers\Api\Tixstock\Ftn\FtnOrderController;
use App\Http\Controllers\Api\Tixstock\Viagogo\ViagogoAutomationController;
use App\Http\Controllers\Api\Tixstock\Viagogo\ViagogoTixstockController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/sanctum/token',[UserController::class, 'sanctumAuth']);



