<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

// Home Route
Route::get('/', [IndexController::class, 'index'])->name('home');
Route::get('/services', [IndexController::class, 'services'])->name('services');
Route::get('/aboute', [IndexController::class, 'about'])->name('about');
Route::get('/contact', [IndexController::class, 'contact'])->name('contact');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    
    // Convenience route for booking
    Route::get('/booking', function() {
        return redirect()->route('bookings.create');
    })->name('booking')->middleware('auth');
});

        Route::get('admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
        Route::post('admin/login', [LoginController::class, 'login']);

// ROUTE ADMIN 
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        
        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/', [DashboardController::class, 'index'])->name('home');
        
        // Bookings Management
        Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'destroy']);
        Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
        Route::patch('bookings/{booking}/payment', [AdminBookingController::class, 'updatePaymentStatus'])->name('bookings.updatePayment');
    
});
