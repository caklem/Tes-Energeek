<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserRequestController;
use App\Http\Controllers\UserHistoryController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Admin Dashboard Routes
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('leave-requests/{id}/approve', [DashboardController::class, 'approve'])->name('leave-requests.approve');
    Route::post('leave-requests/{id}/reject', [DashboardController::class, 'reject'])->name('leave-requests.reject');
    Route::delete('leave-requests/{id}', [DashboardController::class, 'destroy'])->name('leave-requests.destroy');

    // User Management Routes
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::put('users/{user}/password', [UserController::class, 'updatePassword'])->name('users.update-password');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // User Dashboard Routes
    Route::get('user/quota', [UserDashboardController::class, 'index'])->name('user.quota');
    Route::get('user/request', [UserRequestController::class, 'index'])->name('user.request');
    Route::post('user/leave-requests', [UserRequestController::class, 'store'])->name('user.leave-requests.store');
    Route::get('user/history', [UserHistoryController::class, 'index'])->name('user.history');
    Route::post('user/leave-requests/{id}/cancel', [UserHistoryController::class, 'cancel'])->name('user.leave-requests.cancel');
    Route::delete('user/leave-requests/{id}', [UserHistoryController::class, 'destroy'])->name('user.leave-requests.destroy');

    // Debug test route
    Route::post('test-submit', function(\Illuminate\Http\Request $request) {
        \Log::info('Test submit received', $request->all());
        return response()->json(['status' => 'success', 'data' => $request->all()]);
    });
});

require __DIR__.'/settings.php';
