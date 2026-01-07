<?php

use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('role')->group(function () {
    Route::get('/list', [RoleController::class, 'list'])->name('role.list');
});
