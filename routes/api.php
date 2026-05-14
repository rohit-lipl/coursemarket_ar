<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;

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



Route::group(['namespace'=>'API'], function(){
    Route::group([
      'prefix' => 'auth'
    ], function() {

        Route::post('register', [AuthController::class, 'index']);

        Route::post('login', [AuthController::class, 'login']);
        Route::post('forgotPassword', [AuthController::class, 'forgotPassword']);
        Route::post('resetPassword',  [AuthController::class, 'resetPassword']);

        Route::group([
          'middleware' => 'auth:api'
        ], function() {
            Route::get('logout', [AuthController::class, 'logout']);
            Route::post('updateProfile', [AuthController::class, 'updateProfile']);
        });
    });

    // APIs that can access after login
    Route::group([
      'middleware' => 'auth:api'
    ], function() {
        // Write your routs here...
    });
});