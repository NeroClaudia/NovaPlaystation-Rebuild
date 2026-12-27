<?php

use App\Http\Controllers\Customer\CustomerDashboardController;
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
    });
