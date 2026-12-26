<?php

use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth',
    'verified',
    'can:access-customer',
])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::inertia('/dashboard', 'customer/dashboard')
            ->name('dashboard');
    });
