<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/me', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::post('/customers', [CustomerController::class, 'store']);
});

Route::get('/test', function () {
    return response()->json([
        'status' => 'ok',
        ' ' => 'API funcionando'
    ]);
});

Route::get('/customers', [CustomerController::class, 'index']);

Route::post('/appointments/store', [AppointmentController::class, 'store']);

Route::get('/appointments', [AppointmentController::class, 'index']);

Route::post('/customers/store', [CustomerController::class, 'store']);

Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);

Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);