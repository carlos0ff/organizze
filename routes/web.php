<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\AppController;

/**
 * Web Controller
 */
Route::prefix('auth')->middleware('guest')->group(function(){
    Route::get("entrar", [AppController::class, "index"])->name("entrar");
});
