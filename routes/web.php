<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CourtController;
use App\Models\Court;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\CustomerController;

// Redirect homepage to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Protected routes
Route::middleware('auth')->group(function () {

    Route::get('/admindashboard', DashboardController::class)
    ->name('admin.dashboard');

    Route::get('/customerdashboard', function () {
    abort_if(auth()->user()->is_admin, 403);

    return Inertia::render('CustomerDashboard', [
        'customerName' => auth()->user()->name,
    ]);
})->name('customer.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    
    Route::resource('courts', CourtController::class);


    Route::get('/customer/courts', function () {
    abort_if(auth()->user()->is_admin, 403);

    $courts = Court::where('status', 'active')
        ->orderBy('name')
        ->get();

    return Inertia::render('Customer/Courts', [
        'courts' => $courts,
    ]);
})->name('customer.courts');

// Customer bookings
Route::get('/my-bookings', [BookingController::class, 'myBookings'])
    ->name('customer.bookings');

Route::get('/courts/{court}/book', [BookingController::class, 'create'])
    ->name('customer.bookings.create');

Route::post('/bookings', [BookingController::class, 'store'])
    ->name('customer.bookings.store');

    // Admin Booking Management
Route::get('/bookings', [BookingController::class, 'index'])
    ->name('bookings.index');

Route::patch('/bookings/{booking}/approve', [BookingController::class, 'approve'])
    ->name('bookings.approve');

Route::patch('/bookings/{booking}/reject', [BookingController::class, 'reject'])
    ->name('bookings.reject');


 // Admin Customer Management
Route::get('/customers', [CustomerController::class, 'index'])
    ->name('customers.index');   
});