<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveRequestController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/leave-request', [LeaveRequestController::class, 'history']);
    Route::post('/leave-request', [LeaveRequestController::class, 'store']);
    Route::get('/leave-request/history', [LeaveRequestController::class, 'history']);
    Route::post('/leave-request/{id}/approve', [LeaveRequestController::class, 'approve']);
    Route::post('/leave-request/{id}/reject', [LeaveRequestController::class, 'reject']);
    Route::post('/leave-request/{id}/cancel', [LeaveRequestController::class, 'cancel']);
    Route::delete('/leave-request/{id}', [LeaveRequestController::class, 'destroy']);
});
