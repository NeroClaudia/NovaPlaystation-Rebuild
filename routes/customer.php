<?php

use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\RentalHistoryController;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth',
    ...(app()->environment('local') ? [] : ['verified']),
    'can:access-customer',
])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', CustomerDashboardController::class)
            ->name('dashboard');

        Route::get('/history', RentalHistoryController::class)
            ->name('history');
    });
