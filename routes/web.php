<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomTypeController;

Route::get('/', [HomeController::class, 'index'])->name('homepage.index');

// Step 1: show room types that match the filters
Route::get('/room-types', [RoomTypeController::class, 'index'])->name('room_types.index');

// Step 2: show rooms for a specific room type that match the same filters
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('booking')->name('booking.')->middleware('auth')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/create', [BookingController::class, 'create'])->name('create');
    Route::get('/history', [BookingController::class,'history'])->name('history');
    Route::post('/store', [BookingController::class,'store'])->name('store');
    Route::get('/list', [BookingController::class,'list'])->name('list');
    Route::get('/detail/{booking}', [BookingController::class,'detail'])->name('detail');
});

Route::prefix('payment')->name('payment.')->middleware('auth')->group(function () {
    Route::get('/{bookingId}', [PaymentController::class, 'index'])->name('index');
    Route::get('/gateway/{paymentId}', [PaymentController::class, 'gateway'])->name('gateway');
    Route::post('/store', [PaymentController::class, 'store'])->name('store');
});

Route::middleware(['auth',AdminMiddleware::class])
    ->prefix('/admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');
        Route::get('/profile', fn() => view('admin.profile'))->name('profile');
        Route::get('/form-basic', fn() => view('admin.form-basic'))->name('form');
        Route::get('/table-basic', fn() => view('admin.table-basic'))->name('table-basic');
        Route::get('/icons', fn() => view('admin.icons'))->name('icons');
        Route::get('/blank', fn() => view('admin.blank'))->name('blank');
    });

Route::get('/error', fn() => view('error.404'))->name('error.404');

require __DIR__ . '/Api/Role/web.php';
require __DIR__ . '/Api/Admin/web.php';
