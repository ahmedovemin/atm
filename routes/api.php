<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\BalanceController;

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

Route::middleware('throttle:60,1')->group(function () {


Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('withdraw',[BalanceController::class,'withdraw']);
    Route::get('history',[BalanceController::class,'history']);
    Route::delete('delete/{id}',[BalanceController::class,'delete']);
    Route::post('logout',[UserAuthController::class,'logout']);
});

    Route::post('registration',[UserAuthController::class,'registration']);
    Route::post('login',[UserAuthController::class,'login']);

});
