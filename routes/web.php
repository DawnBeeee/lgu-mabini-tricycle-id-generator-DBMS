<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/verify/{id}', [DriverController::class, 'verify'])->name('drivers.verify');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Schedule::command('drivers:expire-ids')->daily();

Route::middleware('auth')->group(function () {

    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('drivers/{driver}/activate', [DriverController::class, 'activate'])->name('drivers.activate');
    Route::patch('drivers/{driver}/suspend',  [DriverController::class, 'suspend'])->name('drivers.suspend');
    Route::patch('drivers/{driver}/expire',   [DriverController::class, 'expire'])->name('drivers.expire');

    Route::get('drivers/{driver}/print',  [DriverController::class, 'printID'])->name('drivers.print');
    Route::get('/drivers/print-batch',    [DriverController::class, 'printBatch'])->name('drivers.print.batch');
    Route::resource('drivers', DriverController::class);

    Route::middleware('permission:super_admin')
         ->prefix('admin')
         ->name('admin.')
         ->group(function () {
             Route::get('/users',                 [AdminUserController::class, 'index'])->name('users.index');
             Route::get('/users/create',          [AdminUserController::class, 'create'])->name('users.create');
             Route::post('/users',                [AdminUserController::class, 'store'])->name('users.store');
             Route::get('/users/{user}/edit',     [AdminUserController::class, 'edit'])->name('users.edit');
             Route::patch('/users/{user}',        [AdminUserController::class, 'update'])->name('users.update');
             Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
             Route::delete('/users/{user}',       [AdminUserController::class, 'destroy'])->name('users.destroy');
         });
});

require __DIR__.'/auth.php';