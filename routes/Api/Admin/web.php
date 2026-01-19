<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;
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
        Route::get('show_booking/{id}', [BookingController::class, 'show'])->name('showbooking');
        Route::post('add_booking', [BookingController::class, 'store'])->name('bookingadd');
        Route::get('add_booking/check_email', [UserController::class, 'checkEmail'])->name('bookingadd.checkemail');
        Route::get('add_booking/check_room', [RoomController::class, 'checkAvailableRooms'])->name('bookingadd.checkroom');
        Route::post('show_booking/{id}/payment', [PaymentController::class, 'processPayment'])->name('showbooking.payment');
        Route::put('edit_booking/{id}', [BookingController::class, 'update']);
        Route::delete('delete_booking/{id}', [BookingController::class, 'destroy']);
    });
    Route::get('/{any}', function () {
        return view('layouts.admin.app');
    })->where('any', '.*');
});
