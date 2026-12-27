<?php

use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)
    ->name('home');

Route::middleware([
    'auth',
    ...(app()->environment('local') ? [] : ['verified']),
])->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)
        ->name('dashboard');
});

require __DIR__.'/admin.php';
require __DIR__.'/customer.php';
require __DIR__.'/settings.php';
