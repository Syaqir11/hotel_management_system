<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::middleware(['role:admin|staff'])->group(function () {

            Route::get('get_auth_user', [AuthController::class, 'getAuthUser']);

            Route::prefix('dashboard')->group(function () {
                Route::get('/', function () {
                    return view('layouts.admin.app');
                })->name('dashboard');

                Route::get('/booking_list', [BookingController::class, 'list']);
                Route::get('/total_user', [UserController::class, 'getTotalUser']);
                Route::get('/total_staff', [UserController::class, 'getTotalStaff']);
                Route::get('/total_booking', [BookingController::class, 'getTotalBooking']);
            });

            Route::prefix('booking_management')->group(function () {
                Route::get('/booking_list', [BookingController::class, 'list']);
                Route::get('/show_booking/{id}', [BookingController::class, 'show']);
                Route::post('/add_booking', [BookingController::class, 'store']);
                Route::get('/add_booking/check_email', [UserController::class, 'checkEmail']);
                Route::get('/add_booking/check_room', [RoomController::class, 'checkAvailableRooms']);
                Route::post('/show_booking/{id}/payment', [PaymentController::class, 'processPayment']);
                Route::put('/edit_booking/{id}', [BookingController::class, 'update']);
                Route::delete('/delete_booking/{id}', [BookingController::class, 'destroy']);
            });

            Route::prefix('user_management')->group(function () {
                Route::get('/user_list', [UserController::class, 'list']);
                Route::get('/show_user/{id}', [UserController::class, 'show']);
                Route::put('/edit_user/{id}', [UserController::class, 'update']);

                Route::middleware(['role:admin'])->delete('/delete_user/{id}', [UserController::class, 'destroy']);

                Route::post('/add_user', [UserController::class, 'store']);
                Route::get('/add_user/role_list', [RoleController::class, 'list']);
            });

            Route::prefix('staff_management')->group(function () {
                Route::get('/staff_list', [UserController::class, 'list']);
                Route::get('/show_staff/{id}', [UserController::class, 'show']);
                Route::get('/show_staff/payment_history/{id}', [PaymentController::class, 'getStaffHandlePaymentHistory']);
                Route::put('/edit_staff/{id}', [UserController::class, 'update']);

                Route::middleware(['role:admin'])->delete('/delete_staff/{id}', [UserController::class, 'destroy']);

                Route::post('/add_staff', [UserController::class, 'store']);
                Route::get('/add_staff/role_list', [RoleController::class, 'list']);
            });

            Route::prefix('room_management')->group(function () {
                Route::get('/room_list', [RoomController::class, 'list']);
                Route::get('/show_room/{id}', [RoomController::class, 'showRoom']);
                Route::put('/edit_room/{id}', [RoomController::class, 'update']);
                Route::delete('/delete_room/{id}', [RoomController::class, 'destroy']);
                Route::post('/add_room', [RoomController::class, 'store']);
            });

            Route::get('/{any}', function () {
                return view('layouts.admin.app');
            })->where('any', '.*');
        });
    });
});
