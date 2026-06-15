<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});
// Employee CRUD routes - all require auth
Route::resource('employees', EmployeeController::class);
Route::resource('roles', RoleController::class);

require __DIR__ . '/settings.php';
