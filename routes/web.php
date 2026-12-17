<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


/**
 * Web Controller
 */
Route::prefix('auth')->group(function () {
    Route::get('/entrar', [DashboardController::class, 'index']);
});

