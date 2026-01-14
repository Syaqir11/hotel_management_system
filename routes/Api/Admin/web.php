<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::get('dashboard', function () {
        return view('layouts.admin.app');
    });

    Route::get('get_auth_user', [AuthController::class, 'getAuthUser'])->name('getauthuser');

    Route::prefix('dashboard')->group(function () {
        Route::get('booking_list', [BookingController::class, 'list'])->name('list');
        Route::get('total_user', [UserController::class, 'getTotalUser'])->name('totaluser');
        Route::get('total_staff', [UserController::class, 'getTotalStaff'])->name('totalstaff');
        Route::get('total_booking', [BookingController::class, 'getTotalBooking'])->name('totalbooking');
    });

    Route::prefix('booking_management')->group(function () {
        Route::get('booking_list', [BookingController::class, 'list'])->name('bookinglist');
        Route::post('add_booking', [BookingController::class, 'store'])->name('bookingadd');
        Route::get('add_booking/check_email', [UserController::class, 'checkEmail'])->name('bookingadd.checkemail');
    });
    Route::get('/{any}', function () {
        return view('layouts.admin.app');
    })->where('any', '.*');
});
