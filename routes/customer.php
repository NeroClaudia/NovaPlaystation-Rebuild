<?php

use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\RentalHistoryController;
use App\Http\Controllers\Customer\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth',
    ...(app()->environment('local') ? [] : ['verified']),
    'can:access-customer',
])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get(
            '/dashboard',
            CustomerDashboardController::class
        )->name('dashboard');

        Route::get(
            '/history',
            RentalHistoryController::class
        )->name('history');

        Route::get(
            '/checkout',
            [CheckoutController::class, 'show']
        )->name('checkout');

        Route::post(
            '/checkout',
            [CheckoutController::class, 'store']
        )
            ->middleware([
                'signed',
                'throttle:10,1',
            ])
            ->name('placeOrder');

        Route::get(
            '/transactions/{code}',
            TransactionController::class
        )
            ->where('code', '[A-Za-z0-9]{1,8}')
            ->name('transaction');
    });
