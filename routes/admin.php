<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin: login + dashboard
|--------------------------------------------------------------------------
| There is no link to /login on the public site. Admins type the address,
| sign in, and land on the dashboard with the sidebar.
*/

Route::get('/login', [LoginController::class, 'create'])->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('login.store');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [MessageController::class, 'index'])->name('dashboard');

    Route::prefix('dashboard/admins')->name('dashboard.admins.')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::post('/', [AdminUserController::class, 'store'])->name('store');
        Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('dashboard/projects')->name('dashboard.projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::put('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('dashboard/messages')->name('dashboard.messages.')->group(function () {
        Route::get('/{contact}', [MessageController::class, 'show'])->name('show');
        Route::post('/{contact}/reply', [MessageController::class, 'reply'])->name('reply');
        Route::delete('/{contact}', [MessageController::class, 'destroy'])->name('destroy');
    });
});
