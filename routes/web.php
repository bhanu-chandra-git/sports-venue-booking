<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VenueController as AdminVenueController;
use App\Http\Controllers\Admin\GroundController as AdminGroundController;
use App\Http\Controllers\Admin\SportController as AdminSportController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/venues/search', [VenueController::class, 'search'])->name('venues.search');
Route::get('/venues/{venue}', [VenueController::class, 'show'])->name('venues.show');
Route::get('/venues/{venue}/grounds', [VenueController::class, 'getGrounds'])->name('venues.grounds');
Route::post('/grounds/{ground}/check-availability', [VenueController::class, 'checkAvailability'])->name('grounds.check-availability');

// Authentication routes
Auth::routes();

// Authenticated user routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    
    // Booking routes
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment', [BookingController::class, 'processPayment'])->name('bookings.process-payment');
    
    // API routes for dynamic loading
    Route::get('/venues/{venue}/grounds', [BookingController::class, 'getVenueGrounds']);
    Route::get('/grounds/{ground}/sports', [BookingController::class, 'getGroundSports']);
    Route::post('/grounds/{ground}/check-availability', [BookingController::class, 'checkAvailability']);
});

// Admin routes
Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User management
    Route::resource('users', AdminUserController::class)->except(['create', 'store']);
    Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    
    // Venue management
    Route::resource('venues', AdminVenueController::class);
    
    // Ground management
    Route::resource('grounds', AdminGroundController::class);
    
    // Sport management
    Route::resource('sports', AdminSportController::class);
    
    // Booking management
    Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'destroy']);
    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::get('bookings-calendar', [AdminBookingController::class, 'calendar'])->name('bookings.calendar');
});
