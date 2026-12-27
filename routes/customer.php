<?php

use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth',
    ...(app()->environment('local') ? [] : ['verified']),
    'can:access-customer',
])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::inertia('/dashboard', 'customer/dashboard')
            ->name('dashboard');
    });
