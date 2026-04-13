<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DriverLocationController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// PUBLIC
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register/chauffeur', [AuthController::class, 'registerChauffeur']);
Route::post('/send-otp', [OtpController::class, 'sendOtp']);
Route::post('/verify-otp', [OtpController::class, 'verifyOtp']);

// AUTH
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // CLIENT
    Route::post('/ride', [RideController::class, 'createRide']);

    // GPS
    Route::post('/location', [DriverLocationController::class, 'updateLocation']);
    Route::get('/location/{driver_id}', [DriverLocationController::class, 'getDriverLocation']);
});

// CHAUFFEUR
Route::middleware(['auth:sanctum', 'role:chauffeur'])->group(function () {
    Route::get('/rides', [DriverController::class, 'availableRides']);
    Route::post('/ride/{id}/accept', [DriverController::class, 'acceptRide']);
    Route::post('/ride/{id}/start', [DriverController::class, 'startRide']);
    Route::post('/ride/{id}/complete', [DriverController::class, 'completeRide']);
});

// ADMIN
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/chauffeurs/pending', [AdminController::class, 'pendingDrivers']);
    Route::post('/chauffeurs/{id}/approve', [AdminController::class, 'approve']);
    Route::post('/chauffeurs/{id}/reject', [AdminController::class, 'reject']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/ride/{id}/pay', [PaymentController::class, 'pay']);
});

// callback (public)
Route::post('/payment/callback', [PaymentController::class, 'callback']);