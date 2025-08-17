<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Broadcast;
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {

        return $request->user();
    });

    // Is line ko uncomment karein ya add karein
    Route::post('/logout', [AuthController::class, 'logout']);

});
// Yeh broadcasting authentication ke liye zaroori hai

Broadcast::routes();
