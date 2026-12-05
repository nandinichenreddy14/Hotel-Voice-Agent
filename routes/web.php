<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HotelInfoController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sunrise Grand Hotel AI
|--------------------------------------------------------------------------
| Clean, RESTful routes mapped directly to controllers according to
| Laravel 12 MVC conventions.
|
*/

// 1. Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. AI Receptionist Chat Page (ChatGPT style)
Route::get('/chat', [ChatController::class, 'index'])->name('chat');
Route::post('/chat/message', [ChatController::class, 'message'])->name('chat.message');

// 3. Hotel Information Page
Route::get('/hotel-info', [HotelInfoController::class, 'index'])->name('hotel-info');

// 4. Booking Page & Success Page
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/booking-success', [BookingController::class, 'success'])->name('bookings.success');

// 5. Admin Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
