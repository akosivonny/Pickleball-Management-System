<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CourtController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/customer/courts', [CourtController::class, 'customerIndex']);
    Route::get('/customer/courts/{court}', [CourtController::class, 'bookingDetails']);
    Route::get('/customer/bookings', [BookingController::class, 'customerIndex']);
    Route::post('/customer/bookings', [BookingController::class, 'store']);

    Route::get('/admin/dashboard', DashboardController::class);
    Route::get('/admin/courts', [CourtController::class, 'index']);
    Route::post('/admin/courts', [CourtController::class, 'store']);
    Route::get('/admin/courts/{court}', [CourtController::class, 'show']);
    Route::put('/admin/courts/{court}', [CourtController::class, 'update']);
    Route::delete('/admin/courts/{court}', [CourtController::class, 'destroy']);
    Route::get('/admin/bookings', [BookingController::class, 'adminIndex']);
    Route::patch('/admin/bookings/{booking}/approve', [BookingController::class, 'approve']);
    Route::patch('/admin/bookings/{booking}/reject', [BookingController::class, 'reject']);
    Route::get('/admin/customers', [CustomerController::class, 'index']);
});
