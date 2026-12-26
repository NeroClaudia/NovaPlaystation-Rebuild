<?php

use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth',
    'verified',
    'can:access-admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::inertia('/dashboard', 'admin/dashboard')
            ->name('dashboard');
    });
