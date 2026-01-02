<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BookingController as AdminBooking;
use App\Http\Controllers\Admin\PaymentController as AdminPayment;

Route::get('/', [HotelController::class,'index']);
Route::get('/hotel/{id}', [HotelController::class,'show']);
Route::get('/dashboard', [DashboardController::class,'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function(){
    Route::get('/booking/{hotel}', [BookingController::class,'create']);
    Route::post('/booking/store', [BookingController::class,'store']);
    Route::get('/my-bookings', [BookingController::class,'myBookings'])->name('booking.my');

    Route::get('/payment/{booking}', [PaymentController::class,'pay']);
    Route::post('/payment/process', [PaymentController::class,'process']);
});

Route::prefix('admin')->middleware(['auth'])->group(function(){
    Route::get('/dashboard', [AdminDashboard::class,'index']);
    Route::get('/bookings', [AdminBooking::class,'index']);
    Route::get('/booking/{id}/{status}', [AdminBooking::class,'updateStatus']);
    Route::get('/payments', [AdminPayment::class,'index']);
});

require __DIR__.'/auth.php';
